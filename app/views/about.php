<!-- ══ HEAD ══ -->
<header class="head grain">
  <div class="wrap rel">
    <div class="eyebrow"><?= te('about.eyebrow') ?></div>
    <h1 class="u-ab1 dsp"><?= te('about.title') ?></h1>
    <p class="lede"><?= te('about.lede') ?></p>
  </div>
</header>

<!-- ══ NUMBERS ══ -->
<div class="wrap">
  <div class="facts">
    <?php foreach (items('about_facts') as $f): ?>
    <div class="fact"><b><?= e($f['value'] ?? '') ?></b><span><?= e($f['label'] ?? '') ?></span></div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ══ WHY ══ -->
<section>
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('about.why_title') ?></h2>
      <span class="eyebrow"><?= te('about.why_eyebrow') ?></span>
    </div>
    <div class="two top">
      <div class="rv"><p class="u-ab2 lede"><?= te('about.why_lede') ?></p></div>
      <div class="rv"><?= tp('about.why_text') ?></div>
    </div>
  </div>
</section>

<!-- ══ WHO ══ -->
<section class="u-ab3">
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('about.who_title') ?></h2>
      <span class="eyebrow"><?= te('about.who_eyebrow') ?></span>
    </div>
    <?= steps_list(items('about_who')) ?>
  </div>
</section>

<!-- ══ HOW ══ -->
<section class="u-ab4 grain">
  <div class="wrap rel">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('about.how_title') ?></h2>
      <span class="eyebrow"><?= te('about.how_eyebrow') ?></span>
    </div>
    <p class="u-ab5 rv"><?= te('about.how_intro') ?></p>
    <?= steps_list(items('about_how')) ?>
  </div>
</section>

<!-- ══ TEAM ══ -->
<section>
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('about.people_title') ?></h2>
      <span class="eyebrow"><?= te('about.people_eyebrow') ?></span>
    </div>
    <p class="u-ab6 rv"><?= te('about.people_intro') ?></p>
    <?= team_grid() ?>
  </div>
</section>

<!-- ══ END ══ -->
<?= end_block('about.end_title', 'u-ab7') ?>
