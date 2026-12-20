<?php
/* ChatturAi admin: enquiries, page text, lists (films, team, prices…), settings, users. */
start_session();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$sub = substr($path, strlen('/admin')) ?: '/';
$me = null;
if (!empty($_SESSION['admin_id'])) {
    $q = db()->prepare("SELECT id, email, name FROM admins WHERE id=?");
    $q->execute([$_SESSION['admin_id']]);
    $me = $q->fetch() ?: null;
}

function redirect(string $to): never { header('Location: ' . $to, true, 303); exit; }
function flash(?string $msg = null) {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m;
}
function require_post_csrf(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !csrf_ok($_POST['_csrf'] ?? null)) { http_response_code(419); exit('Session expired. Go back, refresh and try again.'); }
}
function csrf_input(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }

/** store an uploaded image under /uploads and return its public path, or null */
function take_upload(array $f): ?string {
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return null;
    if ($f['size'] > 8 * 1024 * 1024) { flash('Image too large (max 8 MB).'); return null; }
    $info = @getimagesize($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$info['mime'] ?? ''] ?? null;
    if (!$ext) { flash('Only JPG, PNG, WEBP or GIF images can be uploaded.'); return null; }
    $dir = UPLOAD_DIR . '/' . date('Y/m');
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $base = preg_replace('/[^a-z0-9]+/', '-', strtolower(pathinfo($f['name'], PATHINFO_FILENAME))) ?: 'image';
    $name = substr($base, 0, 40) . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) return null;
    return '/uploads/' . date('Y/m') . '/' . $name;
}
/** accept "https://player.mux.com/ID?..." or just the ID */
function mux_id(string $v): string {
    $v = trim($v);
    if (preg_match('~(?:player|stream|image)\.mux\.com/([A-Za-z0-9]+)~', $v, $m)) return $m[1];
    return preg_replace('/[^A-Za-z0-9]/', '', $v);
}
function clean_value(string $type, $v): string {
    $v = is_string($v) ? str_replace("\r\n", "\n", $v) : '';
    return match ($type) { 'mux' => mux_id($v), 'check' => $v ? '1' : '', 'text', 'url', 'image' => trim($v), default => $v };
}

/* ── login / logout ── */
if ($sub === '/login') {
    $err = '';
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!csrf_ok($_POST['_csrf'] ?? null)) $err = 'Session expired, try again.';
        elseif (rate_limited('login', 8, 900)) $err = 'Too many attempts. Wait 15 minutes.';
        else {
            $q = db()->prepare("SELECT * FROM admins WHERE email=?");
            $q->execute([strtolower(trim($_POST['email'] ?? ''))]);
            $a = $q->fetch();
            if ($a && password_verify((string)($_POST['password'] ?? ''), $a['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$a['id'];
                redirect('/admin');
            }
            $err = 'Wrong email or password.';
        }
    }
    $noAdmins = !db()->query("SELECT COUNT(*) FROM admins")->fetchColumn();
    admin_head('Sign in');
    ?>
    <div class="login"><form class="card login-card" method="post">
      <?= csrf_input() ?>
      <a class="brand" href="/"><img src="/themes/advanced/img/logo.svg" alt=""><b>CHATTURAI</b></a>
      <h1>Admin</h1>
      <?php if ($noAdmins): ?><p class="err">No admin account yet. Set ADMIN_EMAIL and ADMIN_PASSWORD in the config, then reload.</p><?php endif; ?>
      <label>Email<input type="email" name="email" required autofocus autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
      <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
      <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
      <button class="btn">Sign in</button>
    </form></div>
    <?php admin_foot(); exit;
}
if ($sub === '/logout') { $_SESSION = []; session_destroy(); redirect('/admin/login'); }
if (!$me) redirect('/admin/login');

/* ── layout ── */
function admin_head(string $title, string $active = ''): void {
    global $me;
    $groups = content()['groups']; $lists = content()['lists'];
    ?><!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow"><title><?= e($title) ?> · ChatturAi admin</title>
    <link rel="icon" href="/themes/classic/assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/admin.css?v=<?= @filemtime(ROOT . '/assets/admin.css') ?>"></head><body>
    <?php if ($me): ?>
    <aside class="side" id="side">
      <a class="brand" href="/admin"><img src="/themes/advanced/img/logo.svg" alt=""><b>CHATTURAI</b></a>
      <nav>
        <div class="nh">Inbox</div>
        <a href="/admin/enquiries" class="<?= $active === 'enq' ? 'on' : '' ?>">Enquiries <?php $n = (int)db()->query("SELECT COUNT(*) FROM enquiries WHERE status='new'")->fetchColumn(); if ($n) echo '<span class="badge">' . $n . '</span>'; ?></a>
        <div class="nh">Page text</div>
        <?php foreach ($groups as $k => $g): if (in_array($k, ['site', 'seo', 'email'], true)) continue; ?>
          <a href="/admin/pages?g=<?= $k ?>" class="<?= $active === "g:$k" ? 'on' : '' ?>"><?= e($g['label']) ?></a>
        <?php endforeach; ?>
        <div class="nh">Lists</div>
        <?php foreach ($lists as $k => $l): ?>
          <a href="/admin/lists?l=<?= $k ?>" class="<?= $active === "l:$k" ? 'on' : '' ?>"><?= e($l['label']) ?></a>
        <?php endforeach; ?>
        <div class="nh">Settings</div>
        <a href="/admin/pages?g=site" class="<?= $active === 'g:site' ? 'on' : '' ?>">Site settings</a>
        <a href="/admin/pages?g=email" class="<?= $active === 'g:email' ? 'on' : '' ?>">Email notifications</a>
        <a href="/admin/pages?g=seo" class="<?= $active === 'g:seo' ? 'on' : '' ?>">SEO</a>
        <a href="/admin/users" class="<?= $active === 'users' ? 'on' : '' ?>">Admin users</a>
      </nav>
      <div class="me"><?= e($me['email']) ?> · <a href="/admin/logout">Log out</a></div>
    </aside>
    <button class="menu-btn" onclick="document.getElementById('side').classList.toggle('open')">Menu</button>
    <main class="main">
    <?php if ($f = flash()): ?><div class="flash"><?= e($f) ?></div><?php endif; ?>
    <?php endif;
}
function admin_foot(): void { echo '</main><script src="/assets/admin.js?v=' . @filemtime(ROOT . '/assets/admin.js') . '"></script></body></html>'; }

/** one form control for a field */
function control(string $name, string $type, string $label, string $value): string {
    $id = 'f_' . preg_replace('/[^a-z0-9_]/i', '_', $name);
    $h = '<div class="fld"><label for="' . $id . '">' . e($label) . '</label>';
    switch ($type) {
        case 'area': case 'lines':
            $rows = max(2, min(8, substr_count($value, "\n") + 2, (int)ceil(strlen($value) / 90) + 1));
            $h .= '<textarea id="' . $id . '" name="' . e($name) . '" rows="' . $rows . '">' . e($value) . '</textarea>';
            if ($type === 'lines') $h .= '<small>Each new line starts a new line on the page.</small>';
            break;
        case 'paras':
            $h .= '<textarea id="' . $id . '" name="' . e($name) . '" rows="' . max(4, substr_count($value, "\n") + 3) . '">' . e($value) . '</textarea>'
                . '<small>Leave an empty line between paragraphs. You can use &lt;strong&gt;bold&lt;/strong&gt; and links.</small>';
            break;
        case 'html':
            $h .= '<textarea class="code" id="' . $id . '" name="' . e($name) . '" rows="14" spellcheck="false">' . e($value) . '</textarea><small>HTML.</small>';
            break;
        case 'secret':
            $h .= '<input type="password" id="' . $id . '" name="' . e($name) . '" value="" autocomplete="off" placeholder="' . ($value ? 'Saved (…' . e(substr($value, -4)) . '). Type a new one to replace it.' : 'Not set') . '">'
                . ($value ? '<label class="inline"><input type="checkbox" name="__clear[' . e($name) . ']" value="1"> Remove the saved key</label>' : '');
            break;
        case 'check':
            $h = '<div class="fld chk"><label><input type="hidden" name="' . e($name) . '" value=""><input type="checkbox" name="' . e($name) . '" value="1"' . ($value ? ' checked' : '') . '> ' . e($label) . '</label>';
            break;
        case 'image':
            $h .= '<div class="img-row">' . ($value ? '<img src="' . e($value) . '" alt="">' : '<span class="noimg">No image</span>')
                . '<div><input type="text" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '" placeholder="/uploads/… or https://…">'
                . '<input type="file" name="__file[' . e($name) . ']" accept="image/jpeg,image/png,image/webp,image/gif"><small>Upload a new image, or paste a link.</small></div></div>';
            break;
        case 'mux':
            $h .= '<div class="img-row">' . ($value ? '<img src="' . e(mux_thumb($value, 320)) . '" alt="">' : '<span class="noimg">No video</span>')
                . '<div><input type="text" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '" placeholder="Mux playback ID or player.mux.com link">'
                . '<small>Paste the Mux playback ID, or the whole player.mux.com link.</small></div></div>';
            break;
        default:
            $h .= '<input type="' . ($type === 'url' ? 'url' : 'text') . '" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '">';
    }
    return $h . '</div>';
}

/* ═════════ ENQUIRIES ═════════ */
if ($sub === '/' ) redirect('/admin/enquiries');

if ($sub === '/enquiries/status') {
    require_post_csrf();
    $st = $_POST['status'] ?? '';
    if (in_array($st, ['new', 'contacted', 'closed'], true)) db()->prepare("UPDATE enquiries SET status=? WHERE id=?")->execute([$st, (int)$_POST['id']]);
    redirect('/admin/enquiries?' . ($_POST['back'] ?? ''));
}
if ($sub === '/enquiries/delete') {
    require_post_csrf();
    db()->prepare("DELETE FROM enquiries WHERE id=?")->execute([(int)$_POST['id']]);
    flash('Enquiry deleted.');
    redirect('/admin/enquiries');
}
if ($sub === '/enquiries/export') {
    $rows = db()->query("SELECT * FROM enquiries ORDER BY id DESC")->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="chatturai-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Date', 'Type', 'Status', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Details']);
    foreach ($rows as $r) {
        $d = json_decode((string)$r['details'], true) ?: [];
        fputcsv($out, [$r['id'], $r['created_at'], SOURCES[$r['source']] ?? $r['source'], $r['status'], $r['name'], $r['email'], $r['phone'], $r['subject'], $r['message'],
            implode(' | ', array_map(fn($k, $v) => "$k: $v", array_keys($d), $d))]);
    }
    exit;
}
if ($sub === '/enquiries') {
    $src = $_GET['source'] ?? ''; $st = $_GET['status'] ?? ''; $s = trim($_GET['q'] ?? ''); $open = (int)($_GET['id'] ?? 0);
    $where = []; $args = [];
    if (isset(SOURCES[$src])) { $where[] = 'source=?'; $args[] = $src; }
    if (in_array($st, ['new', 'contacted', 'closed'], true)) { $where[] = 'status=?'; $args[] = $st; }
    if ($s !== '') { $where[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR message LIKE ? OR details LIKE ?)'; array_push($args, ...array_fill(0, 6, "%$s%")); }
    $q = db()->prepare("SELECT * FROM enquiries" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY id DESC LIMIT 500");
    $q->execute($args);
    $rows = $q->fetchAll();
    $bySrc = db()->query("SELECT source, COUNT(*) c FROM enquiries GROUP BY source")->fetchAll(PDO::FETCH_KEY_PAIR);
    $bySt = db()->query("SELECT status, COUNT(*) c FROM enquiries GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
    $back = http_build_query(array_filter(['source' => $src, 'status' => $st, 'q' => $s]));
    $link = fn(array $p) => '/admin/enquiries?' . http_build_query(array_filter(array_merge(['source' => $src, 'status' => $st, 'q' => $s], $p), fn($v) => $v !== ''));
    admin_head('Enquiries', 'enq');
    ?>
    <div class="ph"><h1>Enquiries</h1><a class="btn ghost" href="/admin/enquiries/export">Download CSV</a></div>
    <div class="stats">
      <?php foreach (['' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'] as $k => $l): ?>
        <a class="stat <?= $st === $k ? 'on' : '' ?> <?= $k ?>" href="<?= e($link(['status' => $k])) ?>"><span><?= $l ?></span><b><?= $k === '' ? array_sum($bySt) : (int)($bySt[$k] ?? 0) ?></b></a>
      <?php endforeach; ?>
    </div>
    <div class="bar">
      <div class="seg">
        <a class="<?= $src === '' ? 'on' : '' ?>" href="<?= e($link(['source' => ''])) ?>">All</a>
        <?php foreach (SOURCES as $k => $l): ?><a class="<?= $src === $k ? 'on' : '' ?>" href="<?= e($link(['source' => $k])) ?>"><?= $k === 'apply' ? 'Applications' : e($l) ?> <?= (int)($bySrc[$k] ?? 0) ?></a><?php endforeach; ?>
      </div>
      <form class="search"><?php if ($src) echo '<input type="hidden" name="source" value="' . e($src) . '">'; ?><?php if ($st) echo '<input type="hidden" name="status" value="' . e($st) . '">'; ?>
        <input type="search" name="q" value="<?= e($s) ?>" placeholder="Search name, email, phone, message…"></form>
    </div>
    <div class="list">
      <?php if (!$rows): ?><div class="empty"><?= array_sum($bySt) ? 'Nothing matches.' : 'No enquiries yet. Contact, Book-a-call and Apply submissions will show up here.' ?></div><?php endif; ?>
      <?php foreach ($rows as $r): $d = json_decode((string)$r['details'], true) ?: []; $ph = preg_replace('/\D/', '', (string)$r['phone']); if (strlen($ph) === 10) $ph = '91' . $ph; ?>
      <details class="row" <?= $open === (int)$r['id'] ? 'open' : '' ?> id="e<?= $r['id'] ?>">
        <summary>
          <span class="pip <?= e($r['status']) ?>"></span>
          <span class="who"><b><?= e($r['name']) ?></b><small><?= e($r['email']) ?></small></span>
          <span class="what"><?= $r['subject'] ? '<strong>' . e($r['subject']) . '</strong> · ' : '' ?><?= e(mb_substr((string)$r['message'], 0, 120)) ?></span>
          <span class="tag t-<?= e($r['source']) ?>"><?= $r['source'] === 'apply' ? 'Application' : e(SOURCES[$r['source']] ?? $r['source']) ?></span>
          <span class="when" title="<?= e($r['created_at']) ?>"><?= e(date('j M, g:i a', strtotime($r['created_at']))) ?></span>
        </summary>
        <div class="detail">
          <div>
            <?php if ($r['message']): ?><div class="msg"><?= nl2br(e($r['message'])) ?></div><?php endif; ?>
            <dl class="kv">
              <dt>Email</dt><dd><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></dd>
              <?php if ($r['phone']): ?><dt>Phone</dt><dd><?= e($r['phone']) ?></dd><?php endif; ?>
              <?php foreach ($d as $k => $v): if ((string)$v === '') continue; $isLink = preg_match('~^(https?://)?[^\s@]+\.[a-z]{2,}(/\S*)?$~i', (string)$v); ?>
                <dt><?= e((string)$k) ?></dt><dd><?= $isLink ? '<a href="' . e(preg_match('~^https?://~', $v) ? $v : "https://$v") . '" target="_blank" rel="noopener noreferrer">' . e($v) . '</a>' : nl2br(e((string)$v)) ?></dd>
              <?php endforeach; ?>
              <?php if (!empty($r['mail_status'])): ?><dt>Email</dt><dd class="<?= str_starts_with($r['mail_status'], 'sent') ? '' : 'err' ?>"><?= e($r['mail_status']) ?></dd><?php endif; ?>
              <dt>Received</dt><dd><?= e(date('j M Y, g:i a', strtotime($r['created_at']))) ?></dd>
            </dl>
          </div>
          <div class="side-actions">
            <div class="acts">
              <a class="btn ghost sm" href="mailto:<?= e($r['email']) ?>?subject=<?= rawurlencode('Re: ' . ($r['subject'] ?: 'Your enquiry with ChatturAi')) ?>">Email</a>
              <?php if ($ph): ?><a class="btn ghost sm" href="https://wa.me/<?= $ph ?>" target="_blank" rel="noopener">WhatsApp</a><a class="btn ghost sm" href="tel:+<?= $ph ?>">Call</a><?php endif; ?>
            </div>
            <form method="post" action="/admin/enquiries/status" class="status"><?= csrf_input() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="back" value="<?= e($back) ?>">
              <?php foreach (['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'] as $k => $l): ?><button name="status" value="<?= $k ?>" class="<?= $r['status'] === $k ? 'on' : '' ?>"><?= $l ?></button><?php endforeach; ?>
            </form>
            <form method="post" action="/admin/enquiries/delete" onsubmit="return confirm('Delete this enquiry for good?')"><?= csrf_input() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="link-danger">Delete</button></form>
          </div>
        </div>
      </details>
      <?php endforeach; ?>
    </div>
    <?php admin_foot(); exit;
}

/* ═════════ PAGE TEXT ═════════ */
if ($sub === '/pages') {
    $g = $_GET['g'] ?? 'home';
    $group = content()['groups'][$g] ?? null;
    if (!$group) redirect('/admin');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        require_post_csrf();
        $up = db()->prepare("INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v=VALUES(v)");
        $del = db()->prepare("DELETE FROM settings WHERE k=?");
        $files = $_FILES['__file'] ?? null;
        foreach ($group['fields'] as $key => [$label, $type]) {
            $form = str_replace('.', '__', $key);
            if (!array_key_exists($form, $_POST)) continue;
            $v = clean_value($type, $_POST[$form]);
            if ($type === 'secret') {
                if (!empty($_POST['__clear'][$form])) { $del->execute([$key]); continue; }
                if (trim($v) === '') continue;
                $v = trim($v);
            }
            if ($type === 'image' && $files && ($files['error'][$form] ?? 4) === UPLOAD_ERR_OK) {
                $one = ['name' => $files['name'][$form], 'tmp_name' => $files['tmp_name'][$form], 'error' => $files['error'][$form], 'size' => $files['size'][$form]];
                if ($p = take_upload($one)) $v = $p;
            }
            if ($v === default_value($key)) $del->execute([$key]); else $up->execute([$key, $v]);
        }
        flash('Saved. The live page shows the change now.');
        redirect('/admin/pages?g=' . $g);
    }
    $viewUrl = ['email' => '/contact', 'home' => '/', 'portfolio' => '/portfolio', 'about' => '/about-us', 'contact' => '/contact', 'book' => '/booked', 'legal' => '/privacy-policy', 'apply' => '/apply'][$g] ?? '/';
    admin_head($group['label'], "g:$g");
    ?>
    <div class="ph"><h1><?= e($group['label']) ?></h1><a class="btn ghost" href="<?= $viewUrl ?>" target="_blank">View page ↗</a></div>
    <form method="post" enctype="multipart/form-data" class="card form">
      <?= csrf_input() ?>
      <?php foreach ($group['fields'] as $key => [$label, $type]) echo control(str_replace('.', '__', $key), $type, $label, t($key)); ?>
      <div class="save"><button class="btn">Save changes</button></div>
    </form>
    <?php if ($g === 'email'): ?>
    <form method="post" action="/admin/email-test" class="card form" style="margin-top:18px"><?= csrf_input() ?>
      <h2>Send a test email</h2>
      <p class="muted">Sends a sample enquiry email to the addresses above, using the saved settings.</p>
      <div class="save"><button class="btn ghost">Send test email</button></div>
    </form>
    <?php endif; ?>
    <?php admin_foot(); exit;
}

if ($sub === '/email-test') {
    require_post_csrf();
    $to = array_values(array_unique(array_filter(array_map('trim', explode(',', t('site.notify_email') . ',' . t('email.notify_apply'))))));
    if (!$to) { flash('Add an email address first.'); redirect('/admin/pages?g=email'); }
    $ok = send_mail($to, 'Test email from the ChatturAi website', '<p>This is a test. New enquiries will arrive like this.</p>', 'This is a test. New enquiries will arrive like this.');
    $via = (t('email.resend_key') ?: cfg('RESEND_API_KEY')) ? 'Resend' : "the server's mail()";
    flash($ok ? "Test email sent to " . implode(', ', $to) . " via $via. Check the inbox (and spam)." : "Could not send via $via. " . ($GLOBALS['MAIL_ERROR'] ?? 'Check the key and the From address.'));
    redirect('/admin/pages?g=email');
}

/* ═════════ LISTS ═════════ */
if ($sub === '/lists') {
    $l = $_GET['l'] ?? '';
    $def = content()['lists'][$l] ?? null;
    if (!$def) redirect('/admin');
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'POST') {
        require_post_csrf();
        $act = $_POST['act'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($act === 'save') {
            $data = [];
            $files = $_FILES['__file'] ?? null;
            foreach ($def['fields'] as $k => [$label, $type]) {
                $v = clean_value($type, $_POST[$k] ?? '');
                if ($type === 'image' && $files && ($files['error'][$k] ?? 4) === UPLOAD_ERR_OK) {
                    if ($p = take_upload(['name' => $files['name'][$k], 'tmp_name' => $files['tmp_name'][$k], 'error' => $files['error'][$k], 'size' => $files['size'][$k]])) $v = $p;
                }
                $data[$k] = $v;
            }
            $json = json_encode($data, JSON_UNESCAPED_UNICODE);
            if ($id) db()->prepare("UPDATE items SET data=? WHERE id=? AND list=?")->execute([$json, $id, $l]);
            else {
                $max = db()->prepare("SELECT COALESCE(MAX(sort),0)+10 FROM items WHERE list=?"); $max->execute([$l]);
                db()->prepare("INSERT INTO items (list, sort, data) VALUES (?,?,?)")->execute([$l, (int)$max->fetchColumn(), $json]);
            }
            flash('Saved.');
        } elseif ($act === 'delete') {
            db()->prepare("DELETE FROM items WHERE id=? AND list=?")->execute([$id, $l]);
            flash('Deleted.');
        } elseif ($act === 'toggle') {
            db()->prepare("UPDATE items SET active=1-active WHERE id=? AND list=?")->execute([$id, $l]);
        } elseif ($act === 'up' || $act === 'down') {
            $all = items($l, true);
            $ids = array_column($all, '_id');
            $i = array_search($id, $ids, true);
            $j = $act === 'up' ? $i - 1 : $i + 1;
            if ($i !== false && isset($ids[$j])) { [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]]; }
            $st = db()->prepare("UPDATE items SET sort=? WHERE id=?");
            foreach ($ids as $n => $x) $st->execute([($n + 1) * 10, $x]);
        }
        redirect('/admin/lists?l=' . $l);
    }
    $editing = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
    $rows = items($l, true);
    admin_head($def['label'], "l:$l");
    if ($editing !== null):
        $row = $editing ? (array_values(array_filter($rows, fn($r) => $r['_id'] === $editing))[0] ?? null) : [];
        if ($row === null) redirect('/admin/lists?l=' . $l);
        ?>
        <div class="ph"><h1><?= $editing ? 'Edit' : 'Add' ?> · <?= e($def['label']) ?></h1><a class="btn ghost" href="/admin/lists?l=<?= $l ?>">← Back</a></div>
        <form method="post" enctype="multipart/form-data" class="card form">
          <?= csrf_input() ?><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= (int)$editing ?>">
          <?php foreach ($def['fields'] as $k => [$label, $type]) echo control($k, $type, $label, (string)($row[$k] ?? '')); ?>
          <div class="save"><button class="btn">Save</button></div>
        </form>
    <?php else: ?>
        <div class="ph"><h1><?= e($def['label']) ?></h1><a class="btn" href="/admin/lists?l=<?= $l ?>&edit=0">+ Add new</a></div>
        <div class="card items">
          <?php if (!$rows): ?><div class="empty">Nothing here yet.</div><?php endif; ?>
          <?php foreach ($rows as $n => $r):
              $thumb = '';
              foreach ($def['fields'] as $k => [, $type]) {
                  if ($type === 'image' && !empty($r[$k])) { $thumb = $r[$k]; break; }
                  if ($type === 'mux' && !empty($r[$k]) && !$thumb) $thumb = mux_thumb($r[$k], 240);
              }
              $sub2 = [];
              foreach ($def['fields'] as $k => [, $type]) if ($k !== $def['title'] && in_array($type, ['text', 'lines'], true) && !empty($r[$k])) $sub2[] = $r[$k];
          ?>
          <div class="it <?= $r['_active'] ? '' : 'off' ?>">
            <?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt=""><?php endif; ?>
            <div class="it-t"><b><?= e((string)($r[$def['title']] ?? '—')) ?></b><small><?= e(implode(' · ', array_slice($sub2, 0, 2))) ?><?= $r['_active'] ? '' : ' · hidden' ?></small></div>
            <form method="post" class="it-a"><?= csrf_input() ?><input type="hidden" name="id" value="<?= $r['_id'] ?>">
              <button name="act" value="up" title="Move up" <?= $n === 0 ? 'disabled' : '' ?>>↑</button>
              <button name="act" value="down" title="Move down" <?= $n === count($rows) - 1 ? 'disabled' : '' ?>>↓</button>
              <button name="act" value="toggle"><?= $r['_active'] ? 'Hide' : 'Show' ?></button>
              <a href="/admin/lists?l=<?= $l ?>&edit=<?= $r['_id'] ?>">Edit</a>
              <button name="act" value="delete" class="link-danger" onclick="return confirm('Delete this item?')">Delete</button>
            </form>
          </div>
          <?php endforeach; ?>
        </div>
    <?php endif;
    admin_foot(); exit;
}

/* ═════════ USERS ═════════ */
if ($sub === '/users') {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        require_post_csrf();
        $act = $_POST['act'] ?? '';
        if ($act === 'password') {
            $q = db()->prepare("SELECT password_hash FROM admins WHERE id=?"); $q->execute([$me['id']]);
            if (!password_verify((string)($_POST['current'] ?? ''), (string)$q->fetchColumn())) flash('Current password is wrong.');
            elseif (strlen((string)($_POST['new'] ?? '')) < 8) flash('New password must be at least 8 characters.');
            else { db()->prepare("UPDATE admins SET password_hash=? WHERE id=?")->execute([password_hash($_POST['new'], PASSWORD_DEFAULT), $me['id']]); flash('Password changed.'); }
        } elseif ($act === 'add') {
            $em = strtolower(trim($_POST['email'] ?? ''));
            if (!filter_var($em, FILTER_VALIDATE_EMAIL) || strlen((string)($_POST['password'] ?? '')) < 8) flash('Enter a valid email and a password of at least 8 characters.');
            else {
                try { db()->prepare("INSERT INTO admins (email, name, password_hash, created_at) VALUES (?,?,?,NOW())")->execute([$em, clip($_POST['name'] ?? '', 100), password_hash($_POST['password'], PASSWORD_DEFAULT)]); flash("Added $em."); }
                catch (PDOException $x) { flash('That email already has an account.'); }
            }
        } elseif ($act === 'remove' && (int)$_POST['id'] !== (int)$me['id']) {
            db()->prepare("DELETE FROM admins WHERE id=?")->execute([(int)$_POST['id']]);
            flash('Removed.');
        }
        redirect('/admin/users');
    }
    $admins = db()->query("SELECT id, email, name, created_at FROM admins ORDER BY id")->fetchAll();
    admin_head('Admin users', 'users');
    ?>
    <div class="ph"><h1>Admin users</h1></div>
    <div class="card items">
      <?php foreach ($admins as $a): ?>
      <div class="it"><div class="it-t"><b><?= e($a['name'] ?: $a['email']) ?></b><small><?= e($a['email']) ?><?= (int)$a['id'] === (int)$me['id'] ? ' · you' : '' ?></small></div>
        <?php if ((int)$a['id'] !== (int)$me['id']): ?><form method="post" class="it-a"><?= csrf_input() ?><input type="hidden" name="id" value="<?= $a['id'] ?>"><button name="act" value="remove" class="link-danger" onclick="return confirm('Remove this admin?')">Remove</button></form><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="two-cards">
      <form method="post" class="card form"><?= csrf_input() ?><input type="hidden" name="act" value="add"><h2>Add an admin</h2>
        <div class="fld"><label>Name</label><input type="text" name="name"></div>
        <div class="fld"><label>Email</label><input type="email" name="email" required></div>
        <div class="fld"><label>Password (8+ characters)</label><input type="password" name="password" required autocomplete="new-password"></div>
        <div class="save"><button class="btn">Add admin</button></div></form>
      <form method="post" class="card form"><?= csrf_input() ?><input type="hidden" name="act" value="password"><h2>Change your password</h2>
        <div class="fld"><label>Current password</label><input type="password" name="current" required autocomplete="current-password"></div>
        <div class="fld"><label>New password</label><input type="password" name="new" required autocomplete="new-password"></div>
        <div class="save"><button class="btn">Change password</button></div></form>
    </div>
    <?php admin_foot(); exit;
}

http_response_code(404);
admin_head('Not found');
echo '<div class="ph"><h1>Not found</h1></div>';
admin_foot();
