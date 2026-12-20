<?php
// Copy this file to config.php on the hosting and fill it in. config.php is never committed to git.
// On Railway the same keys are set as environment variables instead.
return [
    'DB_HOST' => 'localhost',
    'DB_PORT' => '3306',
    'DB_NAME' => '',
    'DB_USER' => '',
    'DB_PASS' => '',

    // first admin login (created on the first visit if no admin exists yet)
    'ADMIN_EMAIL'    => 'admin@chatturai.com',
    'ADMIN_PASSWORD' => '',

    'BASE_URL' => 'https://chatturai.com',

    // optional
    'RESEND_API_KEY'  => '',   // empty = send enquiry emails with the hosting's PHP mail()
    'MAIL_FROM'       => 'ChatturAi Website <noreply@chatturai.com>',
    'META_CAPI_TOKEN' => '',   // Meta Conversions API token for /site/meta-track
    'DEBUG' => false,
];
