<?php
/** Book a call → Pick a time → You're booked (own header, like the live funnel pages) */
$v = $page['view'];
$titles = ['book' => 'Book a call — ChatturAi', 'book-time' => 'Pick a time — ChatturAi', 'booked' => "You're booked — ChatturAi"];
$step = ['book' => 1, 'book-time' => 2, 'booked' => 3][$v];
$mail = t('site.email');
function logo_svg(string $id): string {
    return '<svg width="40" height="40" viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="ChatturAi"><defs>'
        . "<clipPath id=\"ck$id\"><rect x=\"0\" y=\"0\" width=\"338\" height=\"500\"/></clipPath><clipPath id=\"ct$id\"><rect x=\"0\" y=\"0\" width=\"500\" height=\"212\"/></clipPath>"
        . "<mask id=\"mk$id\"><rect width=\"500\" height=\"500\" fill=\"#fff\"/><g clip-path=\"url(#ct$id)\"><circle cx=\"251.5\" cy=\"251\" r=\"155.6\" fill=\"none\" stroke=\"#000\" stroke-width=\"12.8\"/></g></mask></defs>"
        . "<g mask=\"url(#mk$id)\"><g clip-path=\"url(#ck$id)\"><circle cx=\"251.5\" cy=\"251\" r=\"121\" fill=\"none\" stroke=\"#CDF000\" stroke-width=\"53\"/></g>"
        . '<circle cx="251.5" cy="251" r="46" fill="#CDF000"/><path d="M347 398 L347 140 Q351 120 399 103 L399 398 Z" fill="#CDF000"/></g></svg>';
}
$CONCEPT = [['Written', "Yes, it's written down"], ['In progress', "It's in progress"], ['Not written', "Not yet, I'd like you to build it with me"]];
$PURPOSE = [['Launch', 'A launch'], ['Brand film', 'A brand film'], ['Investor or pitch', 'Investor or pitch'], ['Campaign', 'A campaign'], ['Feature film', 'A feature film'], ['Something else', 'Something else']];
$BUDGET = [['$3,000 to $6,000', '$3,000 to $6,000'], ['$6,000 to $10,000', '$6,000 to $10,000'], ['$10,000+', '$10,000+'], ['Feature, $30,000+', 'Feature film, $30,000+']];
function opts(string $name, array $items): string {
    $h = '<div class="opts">';
    foreach ($items as [$val, $label]) $h .= '<label class="opt"><input type="radio" name="' . $name . '" value="' . e($val) . '" required><span>' . e($label) . '</span></label>';
    return $h . '</div>';
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= e($titles[$v]) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;700;800;900&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<link rel="icon" href="/themes/classic/assets/images/favicon.png">
<?php if ($v === 'book-time'): ?><link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet"><?php endif; ?>
<script type="text/javascript">
(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window, document, "clarity", "script", "xj6ld4pvda");
</script>
<link href="/themes/advanced/css/style.css?v=<?= @filemtime(ROOT . '/themes/advanced/css/style.css') ?>" rel="stylesheet" type="text/css">
<link href="/assets/site.css?v=<?= @filemtime(ROOT . '/assets/site.css') ?>" rel="stylesheet" type="text/css">
<script src="/themes/main/js/meta.js"></script>
</head>
<body class="<?= e($page['body']) ?>">

<?php if ($v !== 'booked'): ?>
<header class="grain">
  <div class="wrap rel">
    <a class="brand" href="/"><?= logo_svg('F') ?><b>CHATTURAI</b></a>
    <div class="steps">
      <?php for ($i = 1; $i <= 3; $i++): ?><div class="step<?= $i <= $step ? ' on' : '' ?>"><i></i></div><?php endfor; ?>
    </div>
    <div class="steplabels">
      <span<?= $step === 1 ? ' class="on"' : '' ?>>01 · Your details</span>
      <span<?= $step === 2 ? ' class="on"' : '' ?>>02 · Pick a time</span>
      <span>03 · Confirmed</span>
    </div>
    <?php if ($v === 'book-time'): ?>
      <h1 class="dsp"><?= te('book.time_title') ?></h1>
      <p class="sub"><?= te('book.time_sub') ?></p>
    <?php endif; ?>
  </div>
</header>
<?php endif; ?>

<?php if ($v === 'book'): ?>
<section>
  <div class="wrap">
    <form id="form" class="js-form" data-form="book" action="/book-a-call" method="post" novalidate>
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="q" data-q="name">
        <label for="fName">Your name <span class="req">*</span></label>
        <input type="text" id="fName" name="name" autocomplete="name" placeholder="First and last" required>
        <div class="err">We need a name for the call.</div>
      </div>
      <div class="q" data-q="email">
        <label for="fEmail">Email <span class="req">*</span></label>
        <div class="hint">This is where the calendar invite goes. Work or personal, whichever you actually read.</div>
        <input type="email" id="fEmail" name="email" autocomplete="email" placeholder="name@email.com" required data-type="email">
        <div class="err">Please enter a working email address.</div>
      </div>
      <div class="q" data-q="phone">
        <label for="fPhone">Phone number <span class="req">*</span></label>
        <div class="hint">We only use it if something goes wrong with the call.</div>
        <div class="phone">
          <?= dial_picker('country_code') ?>
          <input type="tel" id="fPhone" name="phone" autocomplete="tel" inputmode="numeric" placeholder="Phone number" required data-type="phone">
        </div>
        <div class="err">Please enter a valid phone number.</div>
      </div>
      <div class="q" data-q="brand">
        <label for="fBrand">Website or Instagram <span class="req">*</span></label>
        <div class="hint">Anywhere we can look at the brand before the call. If there is nothing public yet, just write "nothing yet".</div>
        <input type="text" id="fBrand" name="brand" placeholder="yourbrand.com  ·  @yourbrand  ·  nothing yet" required>
        <div class="err">Give us a link, or write "nothing yet".</div>
      </div>
      <div class="q" data-q="concept">
        <div class="lab">Do you already have a concept written? <span class="req">*</span></div>
        <div class="hint">There is no wrong answer. It just changes how we structure the call.</div>
        <?= opts('concept', $CONCEPT) ?>
        <div class="err">Pick the one that's closest.</div>
      </div>
      <div class="q" data-q="purpose">
        <div class="lab">What is this film for? <span class="req">*</span></div>
        <?= opts('purpose', $PURPOSE) ?>
        <div class="err">Pick the closest one.</div>
      </div>
      <div class="q" data-q="budget">
        <div class="lab">Budget <span class="req">*</span></div>
        <div class="hint"><?= te('book.budget_hint') ?></div>
        <?= opts('budget', $BUDGET) ?>
        <div class="err">Pick a range so we can quote properly.</div>
      </div>
      <div class="q" data-q="timing">
        <label for="fTiming">When do you need it? <span class="req">*</span></label>
        <input type="text" id="fTiming" name="timing" placeholder="A date, a month, or 'no fixed deadline'" required>
        <div class="err">Even a rough answer helps.</div>
      </div>
      <div class="q" data-q="tried">
        <label for="fTried">Have you tried making it yourself? What happened?</label>
        <div class="hint">Optional, but it tells us a lot about where to start.</div>
        <textarea id="fTried" name="tried" style="min-height:90px" placeholder="Tools you tried, quotes you got, where it stalled…"></textarea>
      </div>
      <div class="actions">
        <button type="submit" class="cta" id="next" data-label="Next">Next <span class="dot">→</span></button>
        <span class="note">The calendar opens next. Nothing is booked yet.</span>
      </div>
      <div class="form-error" role="alert" hidden></div>
    </form>
  </div>
</section>
<div id="pageLoader" class="page-loader">
  <div class="loader-box"><div class="spinner"></div><h3>Please wait...</h3><p>Saving your details &amp; loading calendar.</p></div>
</div>

<?php elseif ($v === 'book-time'): ?>
<section class="cal-section">
  <div class="wrap cal-wrap">
    <div class="cal-frame" id="cal" data-url="<?= te('site.calendly') ?>" style="min-width:320px;height:760px"></div>
    <div class="actions back-row"><a class="back" href="/book-a-call">← Back to your details</a></div>
  </div>
</section>
<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

<?php else: /* booked */ ?>
<header class="grain">
  <div class="wrap rel">
    <a class="brand" href="/"><?= logo_svg('T') ?><b>CHATTURAI</b></a>
    <div class="steps"><div class="step"></div><div class="step"></div><div class="step"></div></div>
    <div class="steplabels"><span>01 · Your details</span><span>02 · Pick a time</span><span>03 · Confirmed</span></div>
    <div class="tick">&#10003;</div>
    <h1 class="dsp"><?= te('booked.title') ?></h1>
    <p class="lead"><?= te('booked.lead') ?></p>
  </div>
</header>
<section>
  <div class="wrap">
    <div class="ask grain">
      <div class="rel">
        <h2><?= te('booked.ask_title') ?></h2>
        <?= tp('booked.ask_text') ?>
        <a class="mail" href="mailto:<?= e($mail) ?>?subject=My%20concept"><?= e($mail) ?> <i>&#8594;</i></a>
      </div>
    </div>
    <div class="promise">
      <div class="big dsp" style="text-transform:none"><?= te('booked.promise') ?> <em><?= te('booked.promise_em') ?></em></div>
      <p><?= te('booked.promise_text') ?></p>
    </div>
    <div class="facts">
      <?php foreach (items('booked_facts') as $f): ?>
      <div class="fact"><b><?= e($f['value'] ?? '') ?></b><span><?= lines($f['label'] ?? '') ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<footer class="grain">
  <div class="wrap rel">
    <div class="foot">
      <span>ChatturAi</span><span><?= te('book.foot1') ?></span>
      <?php if ($v === 'booked'): ?><a href="mailto:<?= e($mail) ?>"><?= e($mail) ?></a><?php else: ?><span><?= te('book.foot2') ?></span><?php endif; ?>
    </div>
  </div>
</footer>
<script src="/assets/site.js?v=<?= @filemtime(ROOT . '/assets/site.js') ?>"></script>
<?php if ($v === 'booked'): ?>
<script>
var u = {}; try { u = JSON.parse(sessionStorage.getItem('chatturai_user') || '{}'); } catch (e) {}
if (window.metaEvent) { metaEvent('Schedule', u); metaEvent('Bookings', u); }
try { sessionStorage.removeItem('chatturai_user'); } catch (e) {}
</script>
<?php endif; ?>
</body>
</html>
