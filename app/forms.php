<?php
/* POST endpoints for the public forms. All answer with JSON. */

/* Meta Conversions API bridge used by /themes/main/js/meta.js (needs META_CAPI_TOKEN in config). */
if ($path === '/site/meta-track') {
    $token = cfg('META_CAPI_TOKEN');
    $pixel = cfg('META_PIXEL_ID', '1973137406794531');
    $b = json_decode((string)file_get_contents('php://input'), true) ?: [];
    if (!$token || empty($b['event_name'])) { http_response_code(204); exit; }
    $h = fn($v) => $v ? hash('sha256', strtolower(trim((string)$v))) : null;
    $u = $b['user_data'] ?? [];
    $user = array_filter([
        'em' => $h($u['email'] ?? ''), 'ph' => $h(preg_replace('/\D/', '', (string)($u['phone'] ?? ''))),
        'fn' => $h($u['first_name'] ?? ''), 'ln' => $h($u['last_name'] ?? ''),
        'client_ip_address' => client_ip(), 'client_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        'fbp' => $b['fbp'] ?? null, 'fbc' => $b['fbc'] ?? null,
    ]);
    $payload = ['data' => [[
        'event_name' => clip($b['event_name'], 50), 'event_time' => time(), 'event_id' => clip($b['event_id'] ?? '', 80),
        'event_source_url' => clip($b['event_source_url'] ?? ($_SERVER['HTTP_REFERER'] ?? ''), 500), 'action_source' => 'website',
        'user_data' => $user, 'custom_data' => (object)($b['custom_data'] ?? []),
    ]]];
    $ch = curl_init("https://graph.facebook.com/v19.0/$pixel/events?access_token=" . urlencode($token));
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 6,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_POSTFIELDS => json_encode($payload)]);
    curl_exec($ch); curl_close($ch);
    http_response_code(204); exit;
}

$forms = ['/contact' => 'contact', '/book-a-call' => 'book-a-call', '/apply' => 'apply'];
if (!isset($forms[$path])) json_out(['ok' => false, 'error' => 'Not found'], 404);
$source = $forms[$path];

if (!empty($_POST['website'])) json_out(['ok' => true]); // honeypot: bots fill it, people never see it
if (!csrf_ok($_POST['_csrf'] ?? null)) json_out(['ok' => false, 'error' => 'Your session expired. Please refresh the page and try again.'], 419);
if (rate_limited('form', 8, 600)) json_out(['ok' => false, 'error' => 'Too many submissions. Please try again in a few minutes.'], 429);

$in = fn(string $k, int $n = 2000) => clip($_POST[$k] ?? '', $n);
$errors = [];
$need = function (array $keys) use ($in, &$errors) { foreach ($keys as $k) if ($in($k) === '') $errors[$k] = 'required'; };
$emailOk = fn($v) => (bool)filter_var($v, FILTER_VALIDATE_EMAIL);
$phoneOk = fn($v) => strlen(preg_replace('/\D/', '', $v)) >= 7;
$dial = preg_match('/^\+\d{1,4}$/', $in('country_code', 6)) ? $in('country_code', 6) : '';

try {
    if ($source === 'contact') {
        $need(['full_name', 'email', 'phone', 'subject', 'message']);
        if ($in('email') && !$emailOk($in('email'))) $errors['email'] = 'invalid';
        if ($in('phone') && !$phoneOk($in('phone'))) $errors['phone'] = 'invalid';
        if ($errors) json_out(['ok' => false, 'errors' => $errors], 422);
        save_enquiry(['source' => 'contact', 'name' => $in('full_name', 150), 'email' => $in('email', 150),
            'phone' => trim("$dial " . $in('phone', 20)), 'subject' => $in('subject', 300), 'message' => $in('message', 8000)]);
        json_out(['ok' => true]);
    }

    if ($source === 'book-a-call') {
        $need(['name', 'email', 'phone', 'brand', 'concept', 'purpose', 'budget', 'timing']);
        if ($in('email') && !$emailOk($in('email'))) $errors['email'] = 'invalid';
        if ($in('phone') && !$phoneOk($in('phone'))) $errors['phone'] = 'invalid';
        if ($errors) json_out(['ok' => false, 'errors' => $errors], 422);
        save_enquiry(['source' => 'book-a-call', 'name' => $in('name', 150), 'email' => $in('email', 150),
            'phone' => trim("$dial " . $in('phone', 20)), 'subject' => $in('purpose', 100), 'message' => $in('tried', 4000),
            'details' => ['Website / Instagram' => $in('brand', 300), 'Concept written?' => $in('concept', 100), 'Film for' => $in('purpose', 100),
                'Budget' => $in('budget', 100), 'When needed' => $in('timing', 200)]]);
        $q = http_build_query(['name' => $in('name', 150), 'email' => $in('email', 150)]);
        json_out(['ok' => true, 'redirect' => '/book-a-call/time?' . $q]);
    }

    if ($source === 'apply') {
        $Q = require APP . '/apply-questions.php';
        $need(array_keys($Q));
        // links arrive without "https://" (see apply.js); add it back
        foreach (['portfolio', 'video'] as $lk) {
            $v = trim((string)($_POST[$lk] ?? ''));
            if ($v !== '' && !preg_match('~^[a-z][a-z0-9+.-]*://~i', $v) && preg_match('~^[^\s/]+\.[^\s/]{2,}~', $v)) $_POST[$lk] = 'https://' . $v;
        }
        foreach ($Q as $k => $q) if (!empty($q['opts']) && $in($k) !== '' && !in_array($in($k), $q['opts'], true)) $errors[$k] = 'invalid';
        if ($errors) json_out(['ok' => false, 'errors' => $errors], 422);

        save_enquiry(['source' => 'apply', 'name' => $in('name', 150), 'email' => $in('email', 150), 'phone' => $in('whatsapp', 40),
            'subject' => 'AI Filmmaker application', 'message' => $in('role', 4000),
            'details' => ['City' => $in('city', 100), 'Can work from Delhi' => $in('delhi', 100), 'Portfolio' => $in('portfolio', 500),
                'Higgsfield' => $in('higgsfield', 100), 'Higgsfield video' => $in('video', 500),
                'Making AI videos for' => $in('experience', 100), 'Salary ₹30k–40k' => $in('salary', 100)]]);

        // also send the answers to the Google Form, so its response sheet keeps filling up
        if ($gf = t('site.gform_apply')) {
            $post = [];
            foreach ($Q as $k => $q) $post['entry.' . $q['entry']] = $in($k, 4000);
            after_reply(function () use ($gf, $post) {
                $ch = curl_init($gf);
                curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_POSTFIELDS => http_build_query($post)]);
                curl_exec($ch);
                if (curl_getinfo($ch, CURLINFO_HTTP_CODE) >= 400) error_log('google form mirror failed');
                curl_close($ch);
            });
        }
        json_out(['ok' => true]);
    }
} catch (Throwable $ex) {
    error_log('form error: ' . $ex->getMessage());
    json_out(['ok' => false, 'error' => 'Something went wrong. Please try again, or email ' . t('site.email') . '.'], 500);
}
