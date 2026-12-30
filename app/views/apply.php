<?php
/* /apply — hiring landing page, in the dark + lime design. Standalone: logo only, no menu, slim footer. */
$Q = require APP . '/apply-questions.php';
$thanks = $page['path'] === '/applied';
$title = $thanks ? 'Application received — ChatturAi' : t('seo.apply.title'); $desc = t('seo.apply.desc'); $og = abs_url(t('seo.og_image'));
function ln_title(string $key, string $tag = 'h2'): string {
    $h = '<' . $tag . ' class="title" data-r="lines">';
    foreach (preg_split('/\r?\n/', trim(t($key))) as $i => $l) $h .= '<span class="ln" style="--l:' . $i . '"><span>' . e($l) . '</span></span>';
    return $h . '</' . $tag . '>';
}
$strip = array_values(array_filter(array_map(fn($f) => $f['mux'] ?? '', items('work_films'))));
foreach (items('work_trailers') as $f) if (!empty($f['mux'])) $strip[] = $f['mux'];
$thumb = fn($id) => 'https://image.mux.com/' . rawurlencode($id) . '/thumbnail.webp?width=480&height=270&fit_mode=smartcrop&time=6';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('js')</script>
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e(base_url() . '/apply') ?>">
<?php if ($thanks): ?><meta name="robots" content="noindex"><?php endif; ?>
<meta property="og:type" content="website"><meta property="og:title" content="<?= e($title) ?>"><meta property="og:description" content="<?= e($desc) ?>"><meta property="og:image" content="<?= e($og) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0C0C0D">
<link rel="icon" href="/themes/classic/assets/images/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<?= t('site.head_code') ?>

<link rel="stylesheet" href="/assets/v2.css?v=<?= @filemtime(ROOT . '/assets/v2.css') ?>">
<link rel="stylesheet" href="/assets/apply.css?v=<?= @filemtime(ROOT . '/assets/apply.css') ?>">
</head>
<body class="v2">

<header class="nav2" id="nav2">
  <div class="shell nav2-in">
    <a class="mark" href="/"><img src="/themes/advanced/img/logo.svg" width="28" height="28" alt=""><span>ChatturAi</span></a>
  </div>
</header>

<?php if ($thanks): ?>
<main class="apply ap-thanks">
  <section class="shell ap-ty">
    <div class="ap-ty-tick" data-r>✓</div>
    <?= ln_title('apply.ty_title', 'h1') ?>
    <p class="ap-ty-text" data-r style="--i:1" id="tyText" data-tpl="<?= te('apply.ty_text') ?>" data-plain="<?= te('apply.ty_text_plain') ?>"><?= te('apply.ty_text_plain') ?></p>
    <dl class="ap-role ap-ty-next" data-r="scale" style="--i:2">
      <?php foreach (items('apply_next') as $r): ?><div><dt><?= e($r['label'] ?? '') ?></dt><dd><?= e($r['value'] ?? '') ?></dd></div><?php endforeach; ?>
    </dl>
    <div class="ap-cta" data-r style="--i:3">
      <a class="btn btn-lime" href="/portfolio"><?= te('apply.ty_cta') ?></a>
      <?php if (t('site.instagram')): ?><a class="ap-ty-link" href="<?= te('site.instagram') ?>" target="_blank" rel="noopener">Follow us on Instagram</a><?php endif; ?>
    </div>
  </section>
</main>
<?php else: ?>
<main class="apply">
  <section class="shell ap-hero">
    <div class="ap-hero-l">
      <?= ln_title('apply.title', 'h1') ?>
      <p data-r style="--i:1"><?= te('apply.lede') ?></p>
      <div class="ap-cta" data-r style="--i:2">
        <a class="btn btn-lime" href="#apply-form"><?= te('apply.cta') ?></a>
        <span><?= te('apply.cta_note') ?></span>
      </div>
    </div>
    <dl class="ap-role" data-r="scale" style="--i:2">
      <?php foreach (items('apply_role') as $r): ?><div><dt><?= e($r['label'] ?? '') ?></dt><dd><?= e($r['value'] ?? '') ?></dd></div><?php endforeach; ?>
    </dl>
  </section>

  <?php if ($strip): ?>
  <div class="strip" aria-hidden="true"><div class="strip-track">
    <?php foreach (array_merge($strip, $strip) as $id): ?><img src="<?= e($thumb($id)) ?>" alt="" decoding="async"><?php endforeach; ?>
  </div></div>
  <?php endif; ?>

  <section class="shell ap-look">
    <?= ln_title('apply.look_title') ?>
    <div class="ap-look-g">
      <?php foreach (items('apply_look') as $i => $r): ?>
      <div data-r style="--i:<?= $i ?>"><h3><?= e($r['title'] ?? '') ?></h3><p><?= e($r['text'] ?? '') ?></p></div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="shell contact2 ap-form" id="apply-form">
    <div class="side">
      <?= ln_title('apply.form_title') ?>
      <p data-r style="--i:1"><?= te('apply.form_intro') ?></p>
    </div>
    <div class="formcard" data-r="scale" style="--i:1">
      <form id="applyForm" action="/apply" method="post" novalidate data-gform="<?= te('site.gform_apply') ?>">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px">
        <?php foreach ($Q as $k => $q): $id = 'ap-' . $k; ?>
        <div class="fld" data-k="<?= $k ?>" data-entry="<?= (int)$q['entry'] ?>">
          <label <?= empty($q['opts']) ? 'for="' . $id . '"' : '' ?> id="<?= $id ?>-l"><?= e($q['label']) ?><span class="req">*</span></label>
          <?php if (!empty($q['hint'])): ?><div class="hint"><?= e($q['hint']) ?></div><?php endif; ?>
          <?php if (!empty($q['opts'])): ?>
            <div class="ap-opts" role="radiogroup" aria-labelledby="<?= $id ?>-l" id="<?= $id ?>">
              <?php foreach ($q['opts'] as $o): ?><label><input type="radio" name="<?= $k ?>" value="<?= e($o) ?>"><span><?= e($o) ?></span></label><?php endforeach; ?>
            </div>
          <?php elseif (!empty($q['long'])): ?>
            <textarea id="<?= $id ?>" name="<?= $k ?>" class="inp" rows="4"></textarea>
          <?php else: ?>
            <input id="<?= $id ?>" name="<?= $k ?>" type="<?= $q['type'] === 'tel' ? 'tel' : 'text' ?>" class="inp" autocomplete="<?= e($q['auto'] ?? 'off') ?>">
          <?php endif; ?>
          <div class="invalid-feedback"></div>
        </div>
        <?php endforeach; ?>
        <div class="invalid-feedback" id="formError" role="alert" style="margin-bottom:16px"></div>
        <div class="form-foot">
          <button type="submit" class="btn btn-lime" id="sendBtn">Send application</button>
          <span>Takes about three minutes.</span>
        </div>
      </form>
    </div>
  </section>
</main>
<?php endif; ?>

<footer class="foot3">
  <div class="shell foot3-in">
    <span>© ChatturAi · Cinematic AI films · India, working worldwide</span>
    <nav aria-label="Footer">
      <?php if (t('site.instagram')): ?><a href="<?= te('site.instagram') ?>" target="_blank" rel="noopener">Instagram</a><?php endif; ?>
      <?php if (t('site.linkedin')): ?><a href="<?= te('site.linkedin') ?>" target="_blank" rel="noopener">LinkedIn</a><?php endif; ?>
      <?php if (t('site.youtube')): ?><a href="<?= te('site.youtube') ?>" target="_blank" rel="noopener">YouTube</a><?php endif; ?>
      <a href="/privacy-policy">Privacy</a>
      <a href="/terms-condition">Terms</a>
    </nav>
  </div>
</footer>

<script src="/assets/apply.js?v=<?= @filemtime(ROOT . '/assets/apply.js') ?>"></script>
</body>
</html>
