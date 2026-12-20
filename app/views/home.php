<?php $hero = t('home.hero_mux'); $heroSrc = mux_play($hero, 'metadata-video-title=showreel&video-title=showreel&autoplay=true&muted=true&loop=true&controls=false'); ?>
<!-- ══ 01 · HERO ══ -->
<header class="hero grain">
  <div class="hero-film">
    <img class="hero-video-poster" id="heroPoster" src="<?= e(mux_thumb($hero)) ?>" alt="ChatturAI showreel" width="1280" height="720" fetchpriority="high" decoding="async">
    <iframe id="heroMuxVideo" class="mux-video mux-video--hero" data-src="<?= e($heroSrc) ?>" allow="accelerometer; gyroscope; encrypted-media; picture-in-picture;" allowfullscreen title="ChatturAI showreel"></iframe>
  </div>
  <div class="hero-veil"></div>
  <div class="wrap hero-in">
    <div class="kicker"><?= te('home.hero_kicker') ?></div>
    <h1 class="dsp hero-h1"><?= tl('home.hero_title') ?></h1>
    <p class="lede sub"><?= str_replace('<br>', '<br class="br-d"> ', tl('home.hero_sub')) ?></p>
  </div>
</header>

<!-- ══ 02 · WORK ══ -->
<section id="work">
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp h2"><?= te('home.work_title') ?></h2>
      <span class="eyebrow"><?= te('home.work_eyebrow') ?></span>
    </div>
    <div class="reel">
      <?php foreach (items('home_films') as $i => $f): ?>
      <article class="film rv">
        <div class="film-head">
          <span class="no"><?= sprintf('%02d', $i + 1) ?></span>
          <h3><?= e($f['title'] ?? '') ?></h3>
          <span class="tag"><?= e($f['tag'] ?? '') ?></span>
        </div>
        <div class="frame"><?= mux_lite($f['mux'] ?? '', $f['title'] ?? '', $f['image'] ?? '') ?></div>
        <p class="film-note"><?= e($f['note'] ?? '') ?></p>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="u-ho2 rv">
      <a class="cta" href="/portfolio"><?= te('home.work_cta') ?> <span class="dot">→</span></a>
      <div class="u-ho3 eyebrow"><?= te('home.work_cta_note') ?></div>
    </div>
  </div>
</section>

<!-- ══ 03 · CRAFT ══ -->
<section id="craft" class="u-ho4 grain">
  <div class="wrap rel">
    <div class="eyebrow rv"><?= te('home.craft_eyebrow') ?></div>
    <h2 class="u-ho5 dsp h2 rv"><?= tl('home.craft_title') ?></h2>
    <?php $crafts = items('crafts'); ?>
    <div class="pipe rv" role="img" aria-label="<?= count($crafts) ?> crafts, the tools do one of them">
      <?php foreach ($crafts as $c): ?>
      <div class="<?= !empty($c['ai']) ? 'node ai' : 'node' ?>"><i></i><span><?= e($c['name'] ?? '') ?></span></div>
      <?php endforeach; ?>
    </div>
    <div class="u-ho6 two">
      <div class="rv"><?= tp('home.craft_left') ?></div>
      <div class="rv"><?= tp('home.craft_right') ?></div>
    </div>
  </div>
</section>

<!-- ══ 04 · PROOF ══ -->
<section>
  <div class="wrap">
    <div class="eyebrow rv"><?= te('home.proof_eyebrow') ?></div>
    <div class="u-ho7 two">
      <div class="rv">
        <blockquote class="quote"><?= te('home.quote') ?></blockquote>
        <p class="quote-sm"><?= te('home.quote_sm') ?></p>
        <div class="attr"><?= te('home.quote_attr') ?></div>
      </div>
      <div class="rv">
        <div class="frame"><?= mux_lite(t('home.quote_mux'), 'Client testimonial', t('home.quote_img'), 'mux-lite mux-lite--testimonial', 'Play testimonial', 'thumbnail-time=2&autoplay=true') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ══ 05 · SCOPE ══ -->
<section class="u-ho4 grain">
  <div class="wrap rel">
    <div class="sec-head rv">
      <h2 class="dsp h2"><?= te('home.scope_title') ?></h2>
      <span class="eyebrow"><?= te('home.scope_eyebrow') ?></span>
    </div>
    <div class="scope">
      <?php foreach (items('scope') as $s): ?>
      <div class="sc rv">
        <span class="from">Starts from</span>
        <b><?= e($s['price'] ?? '') ?></b>
        <span><?= e($s['title'] ?? '') ?></span>
        <em class="dur"><?= e($s['duration'] ?? '') ?></em>
        <span class="meta"><?= e($s['meta'] ?? '') ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="price-note rv"><?= te('home.price_note') ?></p>
    <div class="u-ho8 two rv">
      <div><?= tp('home.scope_text') ?></div>
      <div>
        <div class="u-ho9">
          <a class="cta" href="/contact">Talk to us <span class="dot">→</span></a>
          <p class="cta-line">Or <a class="u-ho10" href="<?= te('site.calendly') ?>" target="_blank">book a 20 minute call</a> if you already know what you want made.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ 06 · STUDIO ══ -->
<section id="studio">
  <div class="wrap">
    <div class="sec-head rv">
      <h2 class="dsp h2"><?= te('home.studio_title') ?></h2>
      <span class="eyebrow"><?= te('home.studio_eyebrow') ?></span>
    </div>
    <div class="u-ho11 two">
      <div class="rv"><p class="lede"><?= te('home.studio_lede') ?></p></div>
      <div class="rv"><?= tp('home.studio_text') ?></div>
    </div>
    <?= team_grid() ?>
    <div class="u-ho12 rv">
      <a href="/about-us" class="u-ho13 eyebrow"><?= te('home.studio_link') ?></a>
    </div>
  </div>
</section>
