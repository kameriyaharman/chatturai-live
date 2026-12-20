<?php
function portfolio_item(array $f, string $ratio): string {
    $q = 'metadata-video-title=1&video-title=1' . (!empty($f['poster']) ? '&poster=' . rawurlencode(abs_url($f['poster'])) : '');
    return '<div class="item rv"><div class="frame ' . $ratio . '"><iframe loading="lazy" src="' . e(mux_play($f['mux'] ?? '', $q)) . '" allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;" allowfullscreen title="' . e($f['title'] ?? 'ChatturAi film') . '"></iframe></div></div>';
}
?>
<!-- ══ HEAD ══ -->
<header class="head grain">
  <div class="wrap rel">
    <div class="eyebrow"><?= te('portfolio.eyebrow') ?></div>
    <h1 class="u-po1 dsp"><?= te('portfolio.title') ?></h1>
    <div class="row">
      <p class="u-po2"><?= te('portfolio.intro') ?></p>
      <span class="eyebrow" id="totalCount"> </span>
    </div>
  </div>
</header>

<!-- ══ FILTER ══ -->
<div class="filter">
  <div class="wrap filter-in">
    <a href="#films" class="on" data-jump>Brand films</a>
    <a href="#trailers" data-jump>Trailers</a>
    <a href="#reels" data-jump>Reels</a>
    <span class="count" id="countLine"> </span>
  </div>
</div>

<!-- ══ FILMS · 16:9 ══ -->
<section id="films">
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('portfolio.films_title') ?></h2>
      <span class="eyebrow"><?= te('portfolio.films_eyebrow') ?></span>
    </div>
    <div class="grid-16" id="gridFilms">
      <?php foreach (items('work_films') as $f) echo portfolio_item($f, 'r16'); ?>
    </div>
  </div>
</section>

<!-- ══ TRAILERS · 16:9 ══ -->
<section id="trailers" class="u-po3 grain">
  <div class="wrap rel">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('portfolio.trailers_title') ?></h2>
      <span class="eyebrow"><?= te('portfolio.trailers_eyebrow') ?></span>
    </div>
    <p class="u-po4 rv"><?= te('portfolio.trailers_intro') ?></p>
    <div class="grid-16" id="gridTrailers">
      <?php foreach (items('work_trailers') as $f) echo portfolio_item($f, 'r16'); ?>
    </div>
  </div>
</section>

<!-- ══ REELS · 9:16 ══ -->
<section id="reels">
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp"><?= te('portfolio.reels_title') ?></h2>
      <span class="eyebrow"><?= te('portfolio.reels_eyebrow') ?></span>
    </div>
    <div class="grid-9" id="gridReels">
      <?php foreach (items('work_reels') as $f) echo portfolio_item($f, 'r9'); ?>
    </div>
  </div>
</section>

<!-- ══ END ══ -->
<?= end_block('portfolio.end_title', 'u-po5') ?>
