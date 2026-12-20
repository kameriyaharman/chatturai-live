<?php $call = '<a href="' . te('site.calendly') . '" target="_blank" rel="noopener">book a twenty minute call</a>'; ?>
<header class="grain">
  <div class="wrap rel">
    <h1 class="dsp"><?= te('contact.title') ?></h1>
    <p class="lede"><?= te('contact.lede') ?></p>
  </div>
</header>
<section>
  <div class="wrap">
    <form id="contactForm" class="contact-form js-form" data-form="contact" action="/contact" method="post" novalidate>
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="q" data-q="full_name">
        <label for="contact-full_name">Your name <span class="req">*</span></label>
        <input type="text" id="contact-full_name" name="full_name" class="text-field w-input" placeholder="Full Name*" autocomplete="name" maxlength="150" required>
        <div class="err">We need a name to reply to.</div>
      </div>
      <div class="q" data-q="email">
        <label for="contact-email">Email <span class="req">*</span></label>
        <div class="hint">Work or personal, whichever you actually read.</div>
        <input type="email" id="contact-email" name="email" class="text-field w-input" placeholder="Email*" autocomplete="email" maxlength="150" required data-type="email">
        <div class="err">Please enter a working email address.</div>
      </div>
      <div class="q" data-q="phone">
        <label for="fPhone">Phone number <span class="req">*</span></label>
        <div class="hint">We only use it if email goes nowhere.</div>
        <div class="phone">
          <?= dial_picker('country_code') ?>
          <input type="tel" id="fPhone" name="phone" class="text-field w-input" placeholder="Phone Number*" autocomplete="tel" inputmode="numeric" maxlength="15" required data-type="phone">
        </div>
        <div class="err">Please enter a valid phone number.</div>
      </div>
      <div class="q" data-q="subject">
        <label for="contact-subject">Subject <span class="req">*</span></label>
        <input type="text" id="contact-subject" name="subject" class="text-field w-input" placeholder="Subject*" maxlength="300" required>
        <div class="err">Add a short subject.</div>
      </div>
      <div class="q" data-q="message">
        <label for="contact-message">What are you trying to make? <span class="req">*</span></label>
        <div class="hint">In as much or as little detail as you like. What it is for, who is going to watch it, and roughly when you need it. If you already have something written, say so and we will ask for it.</div>
        <textarea id="contact-message" name="message" class="text-area w-input" rows="5" placeholder="Write your message here...*" required></textarea>
        <div class="err">Tell us a little about what you have in mind.</div>
      </div>
      <div class="actions">
        <button type="submit" class="cta" data-label="Send">Send <span class="dot">→</span></button>
        <span class="note"><?= te('contact.note') ?></span>
      </div>
      <div class="form-error" role="alert" hidden></div>
      <div class="alt">
        <b><?= te('contact.alt_title') ?></b>
        <p><?= str_replace('{call}', $call, te('contact.alt_text')) ?></p>
      </div>
    </form>
    <div class="sent" id="sent">
      <div class="tick">✓</div>
      <h2 class="dsp"><?= te('contact.sent_title') ?></h2>
      <p><?= te('contact.sent_text') ?></p>
      <p class="u-co1"><a class="u-co2" href="/portfolio">See the work while you wait →</a></p>
    </div>
  </div>
</section>
