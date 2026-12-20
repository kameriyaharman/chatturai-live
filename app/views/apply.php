<?php $Q = require APP . '/apply-questions.php'; ?>
<header class="grain">
  <div class="wrap rel">
    <div class="eyebrow ap-eyebrow"><?= te('apply.eyebrow') ?></div>
    <h1 class="dsp"><?= tl('apply.title') ?></h1>
    <p class="lede"><?= te('apply.lede') ?></p>
    <div class="ap-cta"><a class="cta" href="#apply-form">Apply now <span class="dot">↓</span></a></div>
  </div>
</header>

<section class="ap-info">
  <div class="wrap">
    <dl class="ap-role">
      <?php foreach (items('apply_role') as $r): ?>
      <div><dt><?= e($r['label'] ?? '') ?></dt><dd><?= e($r['value'] ?? '') ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <h2 class="dsp ap-h2"><?= te('apply.look_title') ?></h2>
    <div class="ap-look">
      <?php foreach (items('apply_look') as $i => $r): ?>
      <div><span class="k"><?= sprintf('%02d', $i + 1) ?></span><h3><?= e($r['title'] ?? '') ?></h3><p><?= e($r['text'] ?? '') ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="apply-form" class="ap-form">
  <div class="wrap">
    <h2 class="dsp ap-h2"><?= te('apply.form_title') ?></h2>
    <p class="ap-intro"><?= te('apply.form_intro') ?></p>
    <form class="contact-form js-form" data-form="apply" action="/apply" method="post" novalidate>
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <?php foreach ($Q as $k => $q): $id = 'ap-' . $k; ?>
      <div class="q" data-q="<?= $k ?>">
        <?php if (!empty($q['opts'])): ?>
          <div class="lab" id="<?= $id ?>-l"><?= e($q['label']) ?> <span class="req">*</span></div>
        <?php else: ?>
          <label for="<?= $id ?>"><?= e($q['label']) ?> <span class="req">*</span></label>
        <?php endif; ?>
        <?php if (!empty($q['hint'])): ?><div class="hint"><?= e($q['hint']) ?></div><?php endif; ?>
        <?php if (!empty($q['opts'])): ?>
          <div class="opts" role="radiogroup" aria-labelledby="<?= $id ?>-l">
            <?php foreach ($q['opts'] as $o): ?>
            <label class="opt"><input type="radio" name="<?= $k ?>" value="<?= e($o) ?>" required><span><?= e($o) ?></span></label>
            <?php endforeach; ?>
          </div>
          <div class="err">Pick one.</div>
        <?php elseif (!empty($q['long'])): ?>
          <textarea id="<?= $id ?>" name="<?= $k ?>" rows="4" required></textarea>
          <div class="err">This one is required.</div>
        <?php else: ?>
          <input type="<?= $q['type'] === 'url' ? 'text' : $q['type'] ?>" id="<?= $id ?>" name="<?= $k ?>" autocomplete="<?= e($q['auto'] ?? 'off') ?>" required
            data-type="<?= $q['type'] === 'tel' ? 'phone' : $q['type'] ?>"<?= $q['type'] === 'url' ? ' inputmode="url" placeholder="https://"' : '' ?>>
          <div class="err"><?= $q['type'] === 'email' ? 'Please enter a working email address.' : ($q['type'] === 'url' ? 'Paste a full link, for example https://youtu.be/…' : ($q['type'] === 'tel' ? 'Enter a full number, with country code if outside India.' : 'This one is required.')) ?></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
      <div class="actions">
        <button type="submit" class="cta" data-label="Send application">Send application <span class="dot">→</span></button>
        <span class="note">Takes about three minutes.</span>
      </div>
      <div class="form-error" role="alert" hidden></div>
    </form>
    <div class="sent" id="sent">
      <div class="tick">✓</div>
      <h2 class="dsp"><?= te('apply.sent_title') ?></h2>
      <p><?= te('apply.sent_text') ?></p>
      <p class="u-co1"><a class="u-co2" href="/portfolio">See our work meanwhile →</a></p>
    </div>
  </div>
</section>
