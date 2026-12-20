<?php
/** @var array $page */
$seoKey = $page['seo'];
$title = $seoKey ? t("seo.$seoKey.title") : 'Page not found — ChatturAi';
$desc  = $seoKey ? t("seo.$seoKey.desc") : '';
$canon = base_url() . ($page['path'] === '/' ? '/' : $page['path']);
$og = abs_url(t('seo.og_image'));
$mail = t('site.email');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="canonical" href="<?= e($canon) ?>" />
    <meta name="robots" content="<?= $page['view'] === '404' ? 'noindex' : 'index,follow,max-image-preview:large' ?>" />
    <meta name="theme-color" content="#0b0f1a" />
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($desc) ?>" />
    <meta name="keywords" content="AI ads, ad creation agency, creative strategy, brand storytelling, AI video production, ad agency India, Instagram ads, Google Veo, Midjourney" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="ChatturAI" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:url" content="<?= e($canon) ?>" />
    <meta property="og:title" content="<?= e($title) ?>" />
    <meta property="og:description" content="<?= e($desc) ?>" />
    <meta property="og:image" content="<?= e($og) ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= e($title) ?>" />
    <meta name="twitter:description" content="<?= e($desc) ?>" />
    <meta name="twitter:image" content="<?= e($og) ?>" />
    <link rel="icon" href="/themes/classic/assets/images/favicon.png" />
    <link rel="apple-touch-icon" href="<?= e($og) ?>" sizes="180x180" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<?= t('site.head_code') ?>

    <script type="application/ld+json">
    <?= json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'ChatturAI', 'url' => base_url() . '/',
        'logo' => $og, 'description' => 'Creative ad-creation agency blending AI and storytelling to produce high-impact ads, videos, and brand content.',
        'foundingDate' => '2025', 'foundingLocation' => 'India',
        'sameAs' => array_values(array_filter([t('site.instagram'), t('site.linkedin'), t('site.youtube')])),
        'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => $mail, 'availableLanguage' => ['en', 'hi']]]],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
    <link href="/themes/advanced/css/style.css?v=<?= @filemtime(ROOT . '/themes/advanced/css/style.css') ?>" rel="stylesheet" type="text/css">
    <link href="/assets/site.css?v=<?= @filemtime(ROOT . '/assets/site.css') ?>" rel="stylesheet" type="text/css">
</head>
<body class="<?= e($page['body']) ?>">

<nav class="nav" id="nav">
  <div class="wrap nav-in">
    <a class="brand" href="/">
      <img src="/themes/advanced/img/logo.svg" width="30" height="30" alt="ChatturAi">
      <b>CHATTURAI</b>
    </a>
    <div class="links">
      <a href="/portfolio">Work</a>
      <a href="/about-us">About us</a>
      <a class="cta-s" href="/contact">Talk to us</a>
    </div>
    <button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span></button>
  </div>
</nav>
<div class="menu" id="menu" hidden>
  <div class="menu-in">
    <a href="/">Home</a>
    <a href="/portfolio">Work</a>
    <a href="/about-us">About us</a>
    <a href="/contact">Talk to us</a>
    <div class="menu-foot">
      <a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a>
      <span><?= te('site.location') ?></span>
    </div>
  </div>
</div>
<div id="notifications"></div>

<?php require APP . '/views/' . $page['view'] . '.php'; ?>

<footer class="grain">
  <div class="wrap rel">
    <div class="foot-top">
      <div>
        <div class="eyebrow">Reach us at</div>
        <a class="foot-mail" href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a>
      </div>
      <div class="foot-cols">
        <div class="fc">
          <b>Site</b>
          <a href="/">Home</a>
          <a href="/portfolio">Work</a>
          <a href="/about-us">About us</a>
          <a href="/contact">Talk to us</a>
        </div>
        <div class="fc">
          <b>Elsewhere</b>
          <?php if (t('site.instagram')): ?><a href="<?= te('site.instagram') ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
          <?php if (t('site.linkedin')): ?><a href="<?= te('site.linkedin') ?>" target="_blank" rel="noopener">LinkedIn</a><?php endif; ?>
          <?php if (t('site.youtube')): ?><a href="<?= te('site.youtube') ?>" target="_blank" rel="noopener">YouTube</a><?php endif; ?>
        </div>
      </div>
    </div>
    <div class="foot-bot">
      <span><?= te('site.foot_line') ?></span>
      <span><?= te('site.location') ?></span>
      <span><?= te('site.copyright') ?></span>
    </div>
    <div class="foot-legal">
      <a href="/privacy-policy">Privacy Policy</a>
      <a href="/terms-condition">Terms &amp; Conditions</a>
    </div>
  </div>
</footer>

<script src="/themes/advanced/js/home.js"></script>
<script src="/themes/advanced/js/nav.js"></script>
<script src="/assets/site.js?v=<?= @filemtime(ROOT . '/assets/site.js') ?>"></script>
</body>
</html>
