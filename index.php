<?php
require __DIR__ . '/app/bootstrap.php';

$path = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// old URLs → new ones
$redirects = ['/site/booked' => '/booked', '/site/thank-you' => '/booked', '/thank-you' => '/booked', '/about' => '/about-us', '/apply/thank-you' => '/applied', '/work' => '/portfolio'];
if (isset($redirects[$path])) { header('Location: ' . $redirects[$path], true, 301); exit; }

if ($path === '/admin' || str_starts_with($path, '/admin/')) { require APP . '/admin/admin.php'; exit; }

/* ── form endpoints (JSON) ── */
if ($method === 'POST') {
    require APP . '/forms.php';
    exit;
}

/* ── pages ── */
$pages = [
    '/'                 => ['home', 'p-home', 'home'],
    '/portfolio'        => ['portfolio', 'p-portfolio', 'portfolio'],
    '/about-us'         => ['about', 'p-about', 'about'],
    '/contact'          => ['contact', 'p-contact', 'contact'],
    '/privacy-policy'   => ['legal', 'p-legal', 'privacy'],
    '/terms-condition'  => ['legal', 'p-legal', 'terms'],
    '/apply'            => ['apply', 'v2', 'apply'],
    '/applied'          => ['apply', 'v2', 'apply'],
    '/book-a-call'      => ['book', 'p-book', null],
    '/book-a-call/time' => ['book-time', 'p-book', null],
    '/booked'           => ['booked', 'p-confirmed', null],
];

if (!isset($pages[$path])) {
    http_response_code(404);
    $page = ['view' => '404', 'body' => 'p-contact', 'seo' => null, 'path' => $path];
} else {
    [$view, $body, $seo] = $pages[$path];
    $page = ['view' => $view, 'body' => $body, 'seo' => $seo, 'path' => $path];
}

if (in_array($page['view'], ['contact', 'apply', 'book'], true) && $page['path'] !== '/applied') start_session(); // forms need a CSRF token
header('Content-Type: text/html; charset=utf-8');
if ($page['view'] === 'apply') {
    require APP . '/views/apply.php';
} elseif (in_array($page['view'], ['book', 'book-time', 'booked'], true)) {
    require APP . '/views/funnel.php';
} else {
    require APP . '/views/layout.php';
}
