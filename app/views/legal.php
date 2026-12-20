<?php $k = $page['seo'] === 'privacy' ? 'privacy' : 'terms'; ?>
<header class="head grain">
  <div class="wrap rel">
    <div class="eyebrow">Legal</div>
    <h1 class="dsp"><?= tl("legal.{$k}_title") ?></h1>
    <p class="intro"><?= te("legal.{$k}_intro") ?></p>
    <p class="updated"><?= te('legal.updated') ?></p>
  </div>
</header>
<section>
  <div class="wrap doc"><?= t("legal.{$k}_body") ?></div>
</section>
