<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);

/* ── config: config.php on the Linux hosting, environment variables on Railway ── */
$cfgFile = ROOT . '/config.php';
$CFG = is_file($cfgFile) ? (require $cfgFile) : [];
function cfg(string $k, $default = '') {
    global $CFG;
    if (isset($CFG[$k]) && $CFG[$k] !== '') return $CFG[$k];
    $v = getenv($k);
    return ($v === false || $v === '') ? $default : $v;
}

ini_set('display_errors', cfg('DEBUG') ? '1' : '0');
error_reporting(E_ALL);
date_default_timezone_set('Asia/Kolkata');

define('UPLOAD_DIR', ROOT . '/uploads');

/* ── database ── */
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $host = cfg('DB_HOST', cfg('MYSQLHOST', '127.0.0.1'));
    $port = cfg('DB_PORT', cfg('MYSQLPORT', '3306'));
    $name = cfg('DB_NAME', cfg('MYSQLDATABASE', 'chatturai'));
    $user = cfg('DB_USER', cfg('MYSQLUSER', 'root'));
    $pass = cfg('DB_PASS', cfg('MYSQLPASSWORD', ''));
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    migrate($pdo);
    return $pdo;
}

function migrate(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        k VARCHAR(100) PRIMARY KEY, v MEDIUMTEXT NOT NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS items (
        id INT AUTO_INCREMENT PRIMARY KEY, list VARCHAR(50) NOT NULL, sort INT NOT NULL DEFAULT 0,
        active TINYINT(1) NOT NULL DEFAULT 1, data MEDIUMTEXT NOT NULL, INDEX (list, sort)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS enquiries (
        id INT AUTO_INCREMENT PRIMARY KEY, created_at DATETIME NOT NULL, source VARCHAR(20) NOT NULL,
        name VARCHAR(150), email VARCHAR(150), phone VARCHAR(50), subject VARCHAR(300), message TEXT,
        details MEDIUMTEXT, status VARCHAR(20) NOT NULL DEFAULT 'new', page_url VARCHAR(500),
        ip VARCHAR(64), user_agent VARCHAR(300), INDEX (created_at), INDEX (source), INDEX (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    if ((int)$pdo->query("SELECT COALESCE((SELECT v FROM settings WHERE k='_schema'), 1)")->fetchColumn() < 2) {
        try { $pdo->exec("ALTER TABLE enquiries ADD COLUMN mail_status VARCHAR(400) NULL"); } catch (Throwable $e) { /* already there */ }
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('_schema', '2') ON DUPLICATE KEY UPDATE v='2'");
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(150) NOT NULL UNIQUE, name VARCHAR(100),
        password_hash VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // first run: fill the lists with the live site's content, create the admin login
    if (!$pdo->query("SELECT 1 FROM settings WHERE k='_seeded'")->fetchColumn()) {
        $ins = $pdo->prepare("INSERT INTO items (list, sort, data) VALUES (?,?,?)");
        foreach (content()['lists'] as $list => $def) {
            $has = $pdo->prepare("SELECT COUNT(*) FROM items WHERE list=?");
            $has->execute([$list]);
            if ((int)$has->fetchColumn() > 0) continue;
            foreach ($def['items'] as $i => $row) $ins->execute([$list, ($i + 1) * 10, json_encode($row, JSON_UNESCAPED_UNICODE)]);
        }
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('_seeded', '1')");
    }
    // lists added in later versions: seed them once
    foreach (content()['lists'] as $list => $def) {
        $flag = '_seeded_' . $list;
        $q = $pdo->prepare("SELECT 1 FROM settings WHERE k=?"); $q->execute([$flag]);
        if ($q->fetchColumn()) continue;
        $c = $pdo->prepare("SELECT COUNT(*) FROM items WHERE list=?"); $c->execute([$list]);
        if (!(int)$c->fetchColumn()) {
            $ins = $pdo->prepare("INSERT INTO items (list, sort, data) VALUES (?,?,?)");
            foreach ($def['items'] as $i => $row) $ins->execute([$list, ($i + 1) * 10, json_encode($row, JSON_UNESCAPED_UNICODE)]);
        }
        $pdo->prepare("INSERT INTO settings (k, v) VALUES (?, '1')")->execute([$flag]);
    }
    if (!$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn()) {
        $email = cfg('ADMIN_EMAIL', 'admin@chatturai.com');
        $pw = cfg('ADMIN_PASSWORD');
        if ($pw) {
            $pdo->prepare("INSERT INTO admins (email, name, password_hash, created_at) VALUES (?,?,?,NOW())")
                ->execute([strtolower($email), 'Admin', password_hash($pw, PASSWORD_DEFAULT)]);
        }
    }
}

/* ── content ── */
function content(): array {
    static $c = null;
    return $c ??= require APP . '/content.php';
}
function field_def(string $key): ?array {
    foreach (content()['groups'] as $g) if (isset($g['fields'][$key])) return $g['fields'][$key];
    return null;
}
function default_value(string $key): string {
    $d = field_def($key);
    if (!$d) return '';
    $v = (string)$d[2];
    if (str_starts_with($v, '@file:')) $v = (string)@file_get_contents(APP . '/' . substr($v, 6));
    return $v;
}
function settings(): array {
    static $s = null;
    if ($s === null) {
        $s = [];
        try { foreach (db()->query("SELECT k, v FROM settings") as $r) $s[$r['k']] = $r['v']; } catch (Throwable $e) { error_log($e->getMessage()); }
    }
    return $s;
}
/** raw value of a page-text field */
function t(string $key): string {
    $s = settings();
    return array_key_exists($key, $s) ? $s[$key] : default_value($key);
}
/** escaped value */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function te(string $key): string { return e(t($key)); }
/** text where each new line becomes <br> */
function tl(string $key): string { return lines(t($key)); }
function lines(string $s): string { return implode('<br>', array_map('e', preg_split('/\r?\n/', trim($s)))); }
/** paragraphs with light formatting */
function safe_inline(string $s): string {
    $s = strip_tags($s, '<strong><b><em><i><a><br>');
    return preg_replace('/<a\s+(?![^>]*\bhref="(https?:|mailto:|tel:|\/|#))[^>]*>/i', '<a>', $s);
}
function tp(string $key, string $pClass = ''): string {
    $out = '';
    foreach (preg_split('/\r?\n\s*\r?\n/', trim(t($key))) as $p) {
        if (trim($p) === '') continue;
        $out .= '<p' . ($pClass ? ' class="' . $pClass . '"' : '') . '>' . nl2br(safe_inline(trim($p)), false) . '</p>';
    }
    return $out;
}
/** active rows of an editable list */
function items(string $list, bool $all = false): array {
    try {
        $q = db()->prepare("SELECT * FROM items WHERE list=?" . ($all ? '' : ' AND active=1') . " ORDER BY sort, id");
        $q->execute([$list]);
        return array_map(fn($r) => json_decode($r['data'], true) + ['_id' => (int)$r['id'], '_active' => (int)$r['active']], $q->fetchAll());
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        return content()['lists'][$list]['items'] ?? [];
    }
}

/* ── helpers ── */
function mux_play(string $id, string $query = ''): string { return 'https://player.mux.com/' . rawurlencode($id) . ($query ? '?' . $query : ''); }
function mux_thumb(string $id, int $w = 1280): string { return 'https://image.mux.com/' . rawurlencode($id) . "/thumbnail.webp?time=0&width=$w"; }
function base_url(): string {
    $b = cfg('BASE_URL');
    if ($b) return rtrim($b, '/');
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'chatturai.com');
}
function abs_url(string $u): string { return preg_match('~^https?://~', $u) ? $u : base_url() . '/' . ltrim($u, '/'); }
function client_ip(): string { return substr(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 64); }
function clip($v, int $n): string { return mb_substr(trim((string)$v), 0, $n); }
/** work to run after the reply has been sent (emails, Google Form copy) */
$GLOBALS['AFTER_REPLY'] = [];
function after_reply(callable $fn): void { $GLOBALS['AFTER_REPLY'][] = $fn; }

function json_out($data, int $code = 200): never {
    $body = json_encode($data, JSON_UNESCAPED_UNICODE);
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    if (empty($GLOBALS['AFTER_REPLY'])) { echo $body; exit; }
    // send the reply now, so the visitor isn't kept waiting for the slow work
    ignore_user_abort(true);
    @set_time_limit(60);
    header('Content-Encoding: none');
    header('Content-Length: ' . strlen($body));
    header('Connection: close');
    while (ob_get_level() > 0) ob_end_clean();
    echo $body;
    @ob_flush(); @flush();
    if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
    elseif (function_exists('litespeed_finish_request')) litespeed_finish_request();
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    foreach ($GLOBALS['AFTER_REPLY'] as $fn) { try { $fn(); } catch (Throwable $e) { error_log('after_reply: ' . $e->getMessage()); } }
    exit;
}

/* ── sessions + CSRF (admin and public forms) ── */
function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    session_name('ctsid');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
function csrf_token(): string {
    start_session();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
}
function csrf_ok(?string $t): bool {
    start_session();
    return is_string($t) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
}

/* ── saving enquiries + email ── */
const SOURCES = ['contact' => 'Contact form', 'book-a-call' => 'Book a call', 'apply' => 'AI Filmmaker application'];

function rate_limited(string $bucket, int $max, int $seconds): bool {
    $f = sys_get_temp_dir() . '/ct_rl_' . md5($bucket . client_ip());
    $now = time();
    $hits = array_filter(is_file($f) ? (json_decode((string)file_get_contents($f), true) ?: []) : [], fn($t) => $now - $t < $seconds);
    $hits[] = $now;
    @file_put_contents($f, json_encode(array_values($hits)));
    return count($hits) > $max;
}

function save_enquiry(array $e): int {
    db()->prepare("INSERT INTO enquiries (created_at, source, name, email, phone, subject, message, details, page_url, ip, user_agent)
        VALUES (NOW(),?,?,?,?,?,?,?,?,?,?)")->execute([
        $e['source'], clip($e['name'] ?? '', 150), clip($e['email'] ?? '', 150), clip($e['phone'] ?? '', 50),
        clip($e['subject'] ?? '', 300), clip($e['message'] ?? '', 8000),
        !empty($e['details']) ? json_encode($e['details'], JSON_UNESCAPED_UNICODE) : null,
        clip($_SERVER['HTTP_REFERER'] ?? '', 500), client_ip(), clip($_SERVER['HTTP_USER_AGENT'] ?? '', 300),
    ]);
    $id = (int)db()->lastInsertId();
    after_reply(function () use ($e, $id) {
        try { $st = notify_enquiry($e + ['id' => $id]); } catch (Throwable $ex) { $st = 'failed: ' . $ex->getMessage(); }
        try { db()->prepare("UPDATE enquiries SET mail_status=? WHERE id=?")->execute([mb_substr($st, 0, 400), $id]); } catch (Throwable $ex) {}
    });
    return $id;
}

function notify_enquiry(array $e): string {
    $to = array_values(array_filter(array_map('trim', explode(',', t($e['source'] === 'apply' ? 'email.notify_apply' : 'site.notify_email')))));
    if (!$to) return 'not sent: no address set';
    $label = SOURCES[$e['source']] ?? 'Enquiry';
    $rows = array_filter(array_merge(
        ['Name' => $e['name'] ?? '', 'Email' => $e['email'] ?? '', 'Phone' => $e['phone'] ?? '', 'Subject' => $e['subject'] ?? ''],
        $e['details'] ?? [], ['Message' => $e['message'] ?? '']
    ), fn($v) => (string)$v !== '');
    $html = '<div style="font-family:Arial,sans-serif;font-size:14px;color:#111"><h2 style="margin:0 0 12px">New ' . e($label) . '</h2><table cellpadding="7" style="border-collapse:collapse">';
    foreach ($rows as $k => $v) $html .= '<tr><td style="color:#666;vertical-align:top;border-bottom:1px solid #eee;white-space:nowrap">' . e((string)$k) . '</td><td style="border-bottom:1px solid #eee">' . nl2br(e((string)$v)) . '</td></tr>';
    $html .= '</table><p style="margin-top:16px"><a href="' . e(base_url() . '/admin/enquiries?id=' . $e['id']) . '">Open in admin</a></p></div>';
    $text = '';
    foreach ($rows as $k => $v) $text .= "$k: $v\n";
    $subject = "New $label: " . ($e['name'] ?? '');
    $via = (t('email.resend_key') ?: cfg('RESEND_API_KEY')) ? 'Resend' : 'server mail()';
    $GLOBALS['MAIL_ERROR'] = null;
    $ok = send_mail($to, $subject, $html, $text, $e['email'] ?? '');
    return ($ok ? 'sent' : 'FAILED') . " to " . implode(', ', $to) . " via $via" . (!$ok && !empty($GLOBALS['MAIL_ERROR']) ? ' — ' . $GLOBALS['MAIL_ERROR'] : '');
}

/** Resend if RESEND_API_KEY is set (works on Railway), otherwise PHP mail() (works on cPanel hosting). */
function send_mail(array $to, string $subject, string $html, string $text, string $replyTo = ''): bool {
    $from = cfg('MAIL_FROM', 'ChatturAi Website <noreply@' . preg_replace('/^www\./', '', parse_url(base_url(), PHP_URL_HOST) ?: 'chatturai.com') . '>');
    if ($key = (t('email.resend_key') ?: cfg('RESEND_API_KEY'))) {
        $fromAddr = t('email.from') ?: cfg('RESEND_FROM', 'onboarding@resend.dev');
        $fromName = t('email.from_name') ?: 'ChatturAi Website';
        $body = ['from' => str_contains($fromAddr, '<') ? $fromAddr : "$fromName <$fromAddr>", 'to' => $to, 'subject' => $subject, 'html' => $html, 'text' => $text];
        if ($replyTo) $body['reply_to'] = $replyTo;
        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer $key", 'Content-Type: application/json'], CURLOPT_POSTFIELDS => json_encode($body)]);
        $res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $cerr = curl_error($ch); curl_close($ch);
        if (!$code) { $GLOBALS['MAIL_ERROR'] = 'Could not reach Resend: ' . $cerr; return false; }
        if ($code >= 300) { error_log("resend $code $res"); $GLOBALS['MAIL_ERROR'] = "Resend said ($code): " . substr((string)$res, 0, 300); }
        return $code >= 200 && $code < 300;
    }
    $boundary = 'b' . bin2hex(random_bytes(8));
    $headers = "From: $from\r\nMIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"$boundary\"\r\n";
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers .= "Reply-To: $replyTo\r\n";
    $msg = "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\n$text\r\n--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\n\r\n$html\r\n--$boundary--";
    return @mail(implode(',', $to), '=?UTF-8?B?' . base64_encode($subject) . '?=', $msg, $headers);
}
require APP . '/views/_parts.php';
