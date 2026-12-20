<?php
/*
 * Everything the admin can edit, with the live site's current text as the default.
 *
 * Field types:
 *   text   one line, escaped
 *   lines  short text; each new line becomes a <br>
 *   area   longer plain text
 *   paras  paragraphs (blank line between them); <strong>, <em>, <a> allowed
 *   html   raw HTML (legal pages, tracking code)
 *   url    a link
 *   image  an uploaded image (or a path / URL)
 *   mux    a Mux playback ID (the long code in a player.mux.com link)
 *   check  yes / no
 */

$CAL = 'https://calendly.com/nitish-chatturai/the-discovery-call';

return [

/* ───────────────────────── PAGE TEXT ───────────────────────── */
'groups' => [

  'site' => ['label' => 'Site settings', 'fields' => [
    'site.email'      => ['Contact email', 'text', 'contact@chatturai.com'],
    'site.calendly'   => ['Calendly link (20 minute call)', 'url', $CAL],
    'site.location'   => ['Location shown in menu and footer', 'text', 'India'],
    'site.instagram'  => ['Instagram link', 'url', 'https://www.instagram.com/chatturai_official/'],
    'site.linkedin'   => ['LinkedIn link', 'url', 'https://www.linkedin.com/in/nitish-kalra-b21182132/'],
    'site.youtube'    => ['YouTube link', 'url', 'https://www.youtube.com/channel/UCrGMhxRbUX2yg54XFSbaKSQ'],
    'site.foot_line'  => ['Footer line', 'text', 'ChatturAi · Cinematic AI films'],
    'site.copyright'  => ['Footer copyright', 'text', '© All rights reserved'],
    'site.gform_apply'  => ['Google Form that /apply also sends answers to (leave empty to stop)', 'url', 'https://docs.google.com/forms/d/e/1FAIpQLScNLlli8rToo6J_1W3WSQ9cGMgRABBM9uGbQXlR4hiYyAQjeQ/formResponse'],
    'site.head_code'  => ['Tracking code in <head> (Meta Pixel, Clarity, Lucky Orange…)', 'html', <<<'HTML'
<script async defer src="https://tools.luckyorange.com/core/lo.js?site-id=4b3f53a6"></script>
<script type="text/javascript">
(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window, document, "clarity", "script", "xj6ld4pvda");
</script>
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1179643374376765');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=1179643374376765&ev=PageView&noscript=1"/></noscript>
HTML],
  ]],

  'email' => ['label' => 'Email notifications', 'fields' => [
    'site.notify_email' => ['Contact + Book-a-call emails go to (comma separated)', 'text', 'contact@chatturai.com'],
    'email.notify_apply' => ['/apply applications go to (comma separated)', 'text', 'nitish@chatturai.com'],
    'email.resend_key'  => ['Resend API key (from resend.com → API Keys)', 'secret', ''],
    'email.from'        => ['From address (needs chatturai.com verified in Resend; leave empty to use Resend\'s test sender)', 'text', ''],
    'email.from_name'   => ['From name', 'text', 'ChatturAi Website'],
  ]],

  'seo' => ['label' => 'SEO (page titles and descriptions)', 'fields' => [
    'seo.home.title' => ['Home: title', 'text', 'ChatturAI — Creative Ad-Creation Agency | AI-Powered Ads & Brand Storytelling'],
    'seo.home.desc'  => ['Home: description', 'area', 'ChatturAI crafts high-impact AI ads, video campaigns, and brand storytelling. From idea to implementation—AI ad videos, creative strategy, and cinematic content that converts.'],
    'seo.portfolio.title' => ['Work: title', 'text', 'ChatturAI - AI Film Portfolio | Cinematic Work by ChatturAi'],
    'seo.portfolio.desc'  => ['Work: description', 'area', 'Explore cinematic AI films created by ChatturAi, including brand films, commercials, trailers, reels and creative film projects.'],
    'seo.about.title' => ['About: title', 'text', 'ChatturAI About  | AI Film Production Studio'],
    'seo.about.desc'  => ['About: description', 'area', 'Meet ChatturAi, an AI film production studio creating cinematic brand films, trailers, commercials and feature films for brands, writers and producers worldwide.'],
    'seo.contact.title' => ['Contact: title', 'text', 'ChatturAI Contact | Start Your AI Film Project'],
    'seo.contact.desc'  => ['Contact: description', 'area', 'Contact ChatturAi to discuss your brand film, commercial, trailer, reel or feature film. Share your script, concept or creative brief with our studio.'],
    'seo.privacy.title' => ['Privacy: title', 'text', 'ChatturAI | Privacy Policy'],
    'seo.privacy.desc'  => ['Privacy: description', 'area', 'Read the ChatturAi Privacy Policy to understand how we collect, use and protect information, including cookies, analytics and third-party services.'],
    'seo.terms.title' => ['Terms: title', 'text', 'ChatturAI | Terms & Conditions'],
    'seo.terms.desc'  => ['Terms: description', 'area', 'Read the Terms and Conditions governing the use of the ChatturAi website, creative services, project engagements, intellectual property and applicable terms.'],
    'seo.apply.title' => ['Apply: title', 'text', 'Apply — AI Filmmaker (Full time, Delhi) | ChatturAi'],
    'seo.apply.desc'  => ['Apply: description', 'area', 'ChatturAi is hiring AI filmmakers for its Delhi studio. Full time, on site. Share your portfolio and one Higgsfield video; it takes about three minutes.'],
    'seo.og_image' => ['Share image (link previews)', 'image', '/themes/classic/assets/images/big-icon.jpg'],
  ]],

  'home' => ['label' => 'Home page', 'fields' => [
    'home.hero_mux'    => ['Showreel video (Mux playback ID)', 'mux', 'BSLUOz3mUM3EUbX22Zbf00mZBKC029cZBhPVbZsIAavCY'],
    'home.hero_kicker' => ['Hero: small line', 'text', 'Cinematic AI films'],
    'home.hero_title'  => ['Hero: headline', 'lines', "For brands,\nwriters and\nproducers."],
    'home.hero_sub'    => ['Hero: sub line', 'lines', "You bring what you have written.\nWe build everything after it."],
    'home.work_title'  => ['Selected work: heading', 'text', 'Selected work'],
    'home.work_eyebrow'=> ['Selected work: small label', 'text', 'Brand films · Trailers · Reels'],
    'home.work_cta'    => ['Selected work: button', 'text', 'See all work'],
    'home.work_cta_note' => ['Selected work: line next to button', 'text', 'Brand films, feature trailers and reels'],
    'home.craft_eyebrow' => ['Craft: small label', 'text', 'How a film gets built'],
    'home.craft_title' => ['Craft: heading', 'lines', "Made with AI.\nNot by AI."],
    'home.craft_left'  => ['Craft: left text', 'paras', "Twelve crafts go into every film we deliver. The tools do one of them. People do the other eleven.\n\nCharacter consistency and world consistency are where almost every AI video falls apart. A face that shifts between shots, a jacket that changes colour, a room that isn't the same room. Holding those still is the work."],
    'home.craft_right' => ['Craft: right text', 'paras', "What disappeared was the trucks, the crew, the locations and the six week schedule. What did not disappear was the treatment, the shot design, the grade, the mix and the score.\n\n<strong>You describe the place. We build it.</strong> Nothing is shot by you, and nothing needs to exist before we start."],
    'home.proof_eyebrow' => ['Testimonial: small label', 'text', 'A client, on the first call'],
    'home.quote'       => ['Testimonial: big quote', 'area', '"You guys were actually more expensive than my other option. And I still came back."'],
    'home.quote_sm'    => ['Testimonial: small quote', 'area', '"The whole story just got put together, and I could never have done that myself. I couldn\'t have done that story myself in any other way."'],
    'home.quote_attr'  => ['Testimonial: name', 'text', 'Carlos Reyes · Nashville'],
    'home.quote_mux'   => ['Testimonial video (Mux playback ID)', 'mux', 'SjU4vrR02H1fMBVEWqxvbCPF02qlXJMYfD3kZi8vk2vt4'],
    'home.quote_img'   => ['Testimonial video cover image', 'image', '/media/img/testimonials.png'],
    'home.scope_title' => ['Pricing: heading', 'text', 'What we take on'],
    'home.scope_eyebrow' => ['Pricing: small label', 'text', 'Starting prices · Quoted after we read your script'],
    'home.price_note'  => ['Pricing: note under prices', 'area', 'These are starting prices, not fixed prices. Your final quotation is set after we read your script and understand the concept, because complexity is what decides the number. You get that quotation on the call, before anything begins.'],
    'home.scope_text'  => ['Pricing: text next to button', 'paras', 'Every running time above is a range, because the concept decides it. Complexity decides the number, not duration. One character in one world is straightforward. Three characters across four eras, each recognisable in every shot, is a different order of work.'],
    'home.studio_title' => ['Studio: heading', 'text', 'The studio'],
    'home.studio_eyebrow' => ['Studio: small label', 'text', 'India · Working worldwide'],
    'home.studio_lede' => ['Studio: big line', 'area', 'We are a small film studio. Ten people who make cinematic brand films and full feature films, using AI as one tool inside a normal film process.'],
    'home.studio_text' => ['Studio: text', 'paras', "We started because founders kept showing us concepts they had written and could not afford to make. The idea was already good. What was missing was a crew.\n\nSo we built one that works differently. Same treatment, same shot design, same grade and mix as a proper shoot, without the trucks and the schedule."],
    'home.studio_link' => ['Studio: link text', 'text', 'More about the studio →'],
  ]],

  'portfolio' => ['label' => 'Work page', 'fields' => [
    'portfolio.eyebrow' => ['Small label', 'text', 'Selected work'],
    'portfolio.title'   => ['Heading', 'text', 'Work'],
    'portfolio.intro'   => ['Intro', 'area', 'Every one of these started as words in a document. Nobody travelled anywhere. Nothing was shot.'],
    'portfolio.films_title' => ['Films: heading', 'text', 'Films'],
    'portfolio.films_eyebrow' => ['Films: small label', 'text', 'Landscape · 16:9'],
    'portfolio.trailers_title' => ['Trailers: heading', 'text', 'Trailers'],
    'portfolio.trailers_eyebrow' => ['Trailers: small label', 'text', 'Feature films · 16:9'],
    'portfolio.trailers_intro' => ['Trailers: intro', 'area', 'Full features are a different order of work. Complex world building, original score, and a timeline in months rather than weeks. These are the trailers.'],
    'portfolio.reels_title' => ['Reels: heading', 'text', 'Reels'],
    'portfolio.reels_eyebrow' => ['Reels: small label', 'text', 'Vertical · 9:16'],
    'portfolio.end_title' => ['Closing heading', 'lines', 'Yours starts the same way. As words.'],
  ]],

  'about' => ['label' => 'About page', 'fields' => [
    'about.eyebrow' => ['Small label', 'text', 'India · Working worldwide'],
    'about.title'   => ['Heading', 'text', 'ChatturAi Studio'],
    'about.lede'    => ['Intro', 'area', 'We are ten people who make cinematic brand films and full feature films, using AI as one tool inside a normal film process.'],
    'about.why_title' => ['Why: heading', 'text', 'Why this exists'],
    'about.why_eyebrow' => ['Why: small label', 'text', 'The short version'],
    'about.why_lede' => ['Why: big line', 'area', 'People kept showing us things they had already written and could not afford to make.'],
    'about.why_text' => ['Why: text', 'paras', "A brand with a film in mind. A writer with a finished script. A producer with a feature that had been sitting in a drawer for years. Different rooms, the same sentence every time.\n\nThe writing was almost always good. Somebody had sat with it long enough to find the one true thing in it, put it on a page, and then discovered that putting it on a screen cost more than they could justify.\n\nSo it stayed a document. Some tried to build it themselves with AI tools, spent a few weekends on it, and stopped. Not because they lacked taste, but because writing and building are two different disciplines and only one of them got easier.\n\n<strong>What was missing was never the idea. It was a crew.</strong>"],
    'about.who_title' => ['Who: heading', 'text', 'Who we work with'],
    'about.who_eyebrow' => ['Who: small label', 'text', 'Brand films · Feature films'],
    'about.how_title' => ['How: heading', 'text', 'How a film gets made here'],
    'about.how_eyebrow' => ['How: small label', 'text', 'Made with AI · Not by AI'],
    'about.how_intro' => ['How: intro', 'area', 'Nothing about the process is unusual. It is the same sequence a shoot follows. What changed is that one step in the middle no longer needs cameras, trucks, locations or a six week schedule.'],
    'about.people_title' => ['People: heading', 'text', 'The people'],
    'about.people_eyebrow' => ['People: small label', 'text', 'Who you will actually deal with'],
    'about.people_intro' => ['People: intro', 'area', 'Ten of us in total. These are the ones you will speak to, and the ones who make the calls on your film.'],
    'about.end_title' => ['Closing heading', 'lines', "Tell us the idea.\nWe build everything after it."],
  ]],

  'contact' => ['label' => 'Contact page', 'fields' => [
    'contact.title' => ['Heading', 'text', 'Talk to us.'],
    'contact.lede'  => ['Intro', 'area', 'Whatever stage it is at. A concept, a script, a rough thought you have not written down yet. Tell us what you are trying to make and we will come back with an honest answer on what it takes.'],
    'contact.note'  => ['Line next to Send button', 'text', 'We read everything and reply within a working day.'],
    'contact.alt_title' => ['Call box: heading', 'text', 'Already know what you want made?'],
    'contact.alt_text'  => ['Call box: text ({call} becomes the booking link)', 'area', 'If you have a concept ready and you would rather talk it through, {call} instead. You bring the concept, we tell you what it takes to build and what it costs.'],
    'contact.sent_title' => ['After sending: heading', 'text', "Thanks. It's with us."],
    'contact.sent_text'  => ['After sending: text', 'area', 'We read every message ourselves and come back within a working day, usually with a question or two before anything else.'],
  ]],

  'book' => ['label' => 'Book a call + You\'re booked', 'fields' => [
    'book.foot1' => ['Footer line 2', 'text', 'Cinematic brand films from $3,000'],
    'book.foot2' => ['Footer line 3', 'text', 'Delivered in 15 days'],
    'book.budget_hint' => ['Budget hint', 'area', 'Cinematic brand films start at $3,000. Full features start at $30,000. The exact number comes after we read your concept, so pick the range you are working within.'],
    'book.time_title' => ['Pick a time: heading', 'text', 'Pick a time.'],
    'book.time_sub' => ['Pick a time: text', 'area', 'Twenty minutes. Bring the concept, we tell you what it takes to build and what it costs.'],
    'booked.title' => ['Booked: heading', 'text', "You're booked."],
    'booked.lead'  => ['Booked: intro', 'area', 'The invite is in your inbox. Now there is one thing left to do, and it is the thing that makes the call worth having.'],
    'booked.ask_title' => ['Booked: dark box heading', 'text', 'Send us the concept.'],
    'booked.ask_text'  => ['Booked: dark box text', 'paras', "Whatever form it is in. A doc, a note, a screenshot, a voice memo. Rough is fine. Half finished is fine.\n\nWe read it before we speak. That is the difference between twenty minutes of catching up and twenty minutes of building.\n\nDon't have one written? Send us the feeling you want people to walk away with. We will start there."],
    'booked.promise' => ['Booked: big line', 'text', 'Right now it is words on a page.'],
    'booked.promise_em' => ['Booked: big line (green part)', 'text', 'That is the last time it will be.'],
    'booked.promise_text' => ['Booked: text under big line', 'area', 'Fifteen days after we start, the thing you have been carrying around in a document becomes something you can put on a screen in front of the people you built it for.'],
  ]],

  'legal' => ['label' => 'Privacy & Terms', 'fields' => [
    'legal.updated' => ['Last updated line', 'text', 'Last updated 9 August 2026'],
    'legal.privacy_title' => ['Privacy: heading', 'lines', "Privacy\nPolicy"],
    'legal.privacy_intro' => ['Privacy: intro', 'area', 'Chatturai Productions Private Limited respects your privacy and is committed to protecting your personal data. This policy explains how we collect, use, and safeguard your information when you visit our website, interact with our ads, or engage our services.'],
    'legal.privacy_body'  => ['Privacy: full text (HTML)', 'html', '@file:legal-privacy.html'],
    'legal.terms_title' => ['Terms: heading', 'lines', "Terms and\nConditions"],
    'legal.terms_intro' => ['Terms: intro', 'area', 'Welcome to Chatturai Productions Private Limited. These Terms govern your use of our website, our services, and our SMS and messaging communications. By using our website, engaging our services, or opting in to receive messages from us, you agree to these Terms.'],
    'legal.terms_body'  => ['Terms: full text (HTML)', 'html', '@file:legal-terms.html'],
  ]],

  'apply' => ['label' => 'Apply page (hiring)', 'fields' => [
    'apply.title'   => ['Heading', 'lines', "Make films\nwith us."],
    'apply.lede'    => ['Intro', 'area', 'Chatturai is an AI film studio in Delhi. We are hiring AI filmmakers who can take a script to a finished, consistent film, and we shortlist on portfolio alone.'],
    'apply.cta'     => ['Button', 'text', 'Apply in 3 minutes'],
    'apply.cta_note' => ['Line next to button', 'text', 'Full time · On site, Delhi'],
    'apply.look_title' => ['What we look for: heading', 'lines', 'What we look for'],
    'apply.form_title' => ['Form: heading', 'lines', "Apply\nhere"],
    'apply.form_intro' => ['Form: intro', 'area', 'Eleven questions. Be honest about what was AI and what was you; that is what we read most closely.'],
    'apply.ty_title' => ['Thank-you page: heading', 'lines', "Application\nreceived."],
    'apply.ty_text'  => ['Thank-you page: text ({name} and {whatsapp} are filled in)', 'area', 'Thanks, {name}. We watch every portfolio ourselves. If we like your work, we will message you on WhatsApp at {whatsapp}.'],
    'apply.ty_text_plain' => ['Thank-you page: text when the name is not known', 'area', 'Thanks for applying. We watch every portfolio ourselves. If we like your work, we will message you on WhatsApp.'],
    'apply.ty_cta'   => ['Thank-you page: button', 'text', 'See our work meanwhile'],
  ]],
],

/* ───────────────────────── LISTS ───────────────────────── */
'lists' => [

  'home_films' => ['label' => 'Home: selected work', 'title' => 'title', 'fields' => [
      'title' => ['Title', 'text'], 'tag' => ['Label', 'text'], 'mux' => ['Video (Mux playback ID)', 'mux'],
      'image' => ['Cover image', 'image'], 'note' => ['Note under the video', 'area'],
    ], 'items' => [
      ['title' => 'The Promise', 'tag' => 'Brand film', 'mux' => '9ePbcwpZJGkcscFAVV8EB01fx3aHY8wR01ExJvtYpqiMs', 'image' => '/media/img/decath_promise.png', 'note' => 'The concept required depicting an emotionally heavy ascent up a treacherous snowy peak, making the consistent generation of harsh snow dynamics and raw facial expressions the most challenging part to build.'],
      ['title' => 'The Face-Off', 'tag' => 'Nike spec ad', 'mux' => 'nNq5wLb00Kb9ihFatUZRG2T02LkAiwf3deENHgo1x8vmA', 'image' => '/media/img/nike_shoes.jpg', 'note' => 'The concept asked for a high-speed rivalry race between two shoes competing to be selected by a player, and the hardest part was creating distinct visual personalities and maintaining consistent motion physics for both across changing extreme environments.'],
      ['title' => 'The Double Magic', 'tag' => 'AI cosmetics ad', 'mux' => 'meomhCyllhtuY3xZadHeu7TXu02CpN3vGI4PBPpuKtiw', 'image' => '/media/img/beauty.jpg', 'note' => 'The concept asked for a hyper-realistic cosmetics commercial blending vibrant makeup with skincare, and the hardest part was generating consistent, photorealistic textures for the glossy jelly, melting butter, and flawless skin close-ups using AI.'],
  ]],

  'crafts' => ['label' => 'Home: the twelve crafts', 'title' => 'name', 'fields' => [
      'name' => ['Craft', 'text'], 'ai' => ['Highlight as the AI step', 'check'],
    ], 'items' => array_map(fn($c) => ['name' => $c, 'ai' => $c === 'Generation' ? '1' : ''],
      ['Treatment', 'Shot design', 'Storyboard', 'Character', 'World', 'Cinemato­graphy', 'Generation', 'Edit', 'Colour', 'Sound', 'Score', 'Voice'])],

  'scope' => ['label' => 'Home: starting prices', 'title' => 'title', 'fields' => [
      'price' => ['Price', 'text'], 'title' => ['What', 'text'], 'duration' => ['Running time', 'text'], 'meta' => ['Small line', 'text'],
    ], 'items' => [
      ['price' => '$3,000', 'title' => 'Cinematic brand films', 'duration' => '1 to 3 minutes', 'meta' => 'Delivered in 15 days'],
      ['price' => '$30,000', 'title' => 'Full feature films', 'duration' => '60 to 90 minutes', 'meta' => 'Timelines in months'],
      ['price' => '$750', 'title' => 'Concept development', 'duration' => 'A 1 to 3 minute script', 'meta' => 'Credited against the film'],
  ]],

  'team' => ['label' => 'Team', 'title' => 'name', 'fields' => [
      'name' => ['Name', 'text'], 'role' => ['Role', 'text'], 'photo' => ['Photo', 'image'],
    ], 'items' => [
      ['name' => 'Nitish Kalra', 'role' => 'Founder', 'photo' => '/media/team/nitish_final_2.jpg'],
      ['name' => 'Harman Kameriya', 'role' => 'Co-founder & CTO', 'photo' => '/media/team/harman_final.jpg'],
      ['name' => 'Karthik Pillai', 'role' => 'Co-founder', 'photo' => '/media/team/karthik_final.jpg'],
      ['name' => 'Varun Krishna', 'role' => 'Creative director', 'photo' => '/media/team/varun_final.jpg'],
      ['name' => 'Rakesh Nayak', 'role' => 'Creative director', 'photo' => '/media/team/rakesh_final_2.jpg'],
  ]],

  'work_films' => ['label' => 'Work page: films (16:9)', 'title' => 'title', 'fields' => [
      'title' => ['Title', 'text'], 'mux' => ['Video (Mux playback ID)', 'mux'], 'poster' => ['Poster image', 'image'],
    ], 'items' => array_map(fn($r, $i) => ['title' => $r[1], 'mux' => $r[0], 'poster' => '/media/t/t_' . ($i + 1) . '.png'], [
      ['u021AiWSBoeL02Do5Cv8dNRcs02dC7j101yj2KAxZrb5TKU', 'ChatturAi film'], ['jGTKWk00JGBet6qSDJ6BwHS01l00zA8M01jJL9smzjfVmI8', 'ChatturAi film'],
      ['YMnBV2OstLZ01MFv0201b8fjKQ7hvIIKX8V1Ka7l00Fbqzg', 'ChatturAi film'], ['eALIA4MM2LVTUiSSU98MZscPR9nnILLoEh8uM02Gw00J00', 'ChatturAi film'],
      ['9ePbcwpZJGkcscFAVV8EB01fx3aHY8wR01ExJvtYpqiMs', 'The Promise'], ['vYqkS01I6rmWIqtywzeqj5AYkHZlyg00XrY8GSrd4nnCg', 'ChatturAi film'],
      ['dwPEyzO01d2gApJEPvQWZtvUt02HvFfDwNCcpYz9WsMSs', 'ChatturAi film'], ['nNq5wLb00Kb9ihFatUZRG2T02LkAiwf3deENHgo1x8vmA', 'The Face-Off'],
      ['HFjXqbrP00hCuGUnHnIPMV79aCmyKHDJZgg5901uFM8y8', 'ChatturAi film'], ['ofEPmGoMkbhcdRQi1502uT1QF6QphjLPs9j4d8SZlNXA', 'ChatturAi film'],
      ['meomhCyllhtuY3xZadHeu7TXu02CpN3vGI4PBPpuKtiw', 'The Double Magic'], ['vzEz2d7m02Dlc6EKZhAbXGvgzCRUvAmR00rwJEwFzZU02E', 'ChatturAi film'],
    ], range(0, 11))],

  'work_trailers' => ['label' => 'Work page: trailers (16:9)', 'title' => 'title', 'fields' => [
      'title' => ['Title', 'text'], 'mux' => ['Video (Mux playback ID)', 'mux'], 'poster' => ['Poster image', 'image'],
    ], 'items' => [
      ['title' => 'ChatturAi film', 'mux' => '00V1pk5xxmR502aHfIqVmXWl4hJBMKqMVbri01N3MuATaE', 'poster' => '/media/t/t_13.png'],
      ['title' => 'ChatturAi film', 'mux' => '3b01KEOgIT5dHTFIWw7sbwbuVh8Xow3smVUMFaT4KeXY', 'poster' => '/media/t/t_14.png'],
  ]],

  'work_reels' => ['label' => 'Work page: reels (9:16)', 'title' => 'title', 'fields' => [
      'title' => ['Title', 'text'], 'mux' => ['Video (Mux playback ID)', 'mux'],
    ], 'items' => array_map(fn($id) => ['title' => 'ChatturAi film', 'mux' => $id], [
      'SN3kpTxXuvIvJT4WoyGuCpGdsraitNhEVSPBTr4QJLk', 'BazXwvSKWek2Ab017EgsSmojEEqlO4iec9sl3yfgBHkA',
      'va3xcdgShI02pWa6tWE01JvzSs8F01nARWlJ02Tm1Ak02m8c', 'LA3rhfIFdqWXCSXWcU28N3aBwM6u5e02HU3keMM7Sbo00'])],

  'about_facts' => ['label' => 'About: numbers', 'title' => 'value', 'fields' => [
      'value' => ['Number', 'text'], 'label' => ['Label', 'text'],
    ], 'items' => [['value' => '2025', 'label' => 'Founded'], ['value' => '100+', 'label' => 'Films delivered'], ['value' => '10', 'label' => 'People']]],

  'about_who' => ['label' => 'About: who we work with', 'title' => 'title', 'fields' => [
      'title' => ['Heading', 'text'], 'text' => ['Text', 'area'],
    ], 'items' => [
      ['title' => 'Brands', 'text' => 'Companies with something worth saying and a film in mind for saying it. Launches, brand films, campaigns, investor and pitch films.'],
      ['title' => 'Writers', 'text' => 'People with a finished script and no way to get it shot. We build it, and you keep the work.'],
      ['title' => 'Producers', 'text' => 'Features, trailers and proof of concept films, made at a scale that used to need a studio behind it.'],
  ]],

  'about_how' => ['label' => 'About: how a film gets made', 'title' => 'title', 'fields' => [
      'title' => ['Heading', 'text'], 'text' => ['Text', 'area'],
    ], 'items' => [
      ['title' => 'The concept read', 'text' => 'We read what you wrote before we speak. On the call we tell you which parts are strong, which are hard to build, and which are genuinely impossible with the tools that exist today. You leave with an exact quotation.'],
      ['title' => 'Treatment and shot design', 'text' => 'The concept becomes a shot list. Lens language, movement, where the cuts fall, what each frame is doing. This is the part that decides whether the film feels made or generated, and it happens before anything is built.'],
      ['title' => 'Characters and worlds', 'text' => 'Faces, wardrobe, locations, light. Every one is designed and then locked, because the hardest problem in this medium is not making one beautiful frame. It is making the sixtieth frame agree with the first.'],
      ['title' => 'Generation', 'text' => 'This is the step the tools do, and it is one step out of twelve. Which model suits which shot is a judgement, not a setting, and it is the only part of this process that did not exist five years ago.'],
      ['title' => 'Edit, colour, sound, score', 'text' => 'Cut for rhythm, graded for a look, sound designed, and scored to picture. Exactly as a shoot would be finished, by people who do only this.'],
      ['title' => 'Delivery', 'text' => 'Master, plus cutdowns in every ratio you need. Two revision rounds are built into the schedule rather than bolted on at the end.'],
  ]],

  'booked_facts' => ['label' => "You're booked: what happens", 'title' => 'value', 'fields' => [
      'value' => ['Big text', 'text'], 'label' => ['Small text (new line = line break)', 'lines'],
    ], 'items' => [
      ['value' => '20 min', 'label' => "On the call. You read it,\nwe tell you what it takes"],
      ['value' => 'Day 4', 'label' => "First frames. Walk away\nhere and you owe nothing"],
      ['value' => 'Day 15', 'label' => "Master delivered,\nevery ratio you need"],
  ]],

  'apply_role' => ['label' => 'Apply: role details', 'title' => 'label', 'fields' => [
      'label' => ['Label', 'text'], 'value' => ['Value', 'text'],
    ], 'items' => [
      ['label' => 'Role', 'value' => 'AI Filmmaker, full time'],
      ['label' => 'Where', 'value' => 'On site, Dwarka, New Delhi'],
      ['label' => 'Work', 'value' => 'Brand films, ads, trailers and narrative shorts for Indian and global clients'],
      ['label' => 'How we pick', 'value' => 'Portfolio first. If we like your work, we will reach out on WhatsApp.'],
  ]],

  'apply_next' => ['label' => 'Apply: thank-you page steps', 'title' => 'label', 'fields' => [
      'label' => ['Label', 'text'], 'value' => ['Text', 'text'],
    ], 'items' => [
      ['label' => 'Now', 'value' => 'Your application is with us. Nothing else to send.'],
      ['label' => 'Next', 'value' => 'We watch your portfolio and the Higgsfield video you shared.'],
      ['label' => 'If shortlisted', 'value' => 'We message you on WhatsApp to set up a conversation.'],
  ]],

  'apply_look' => ['label' => 'Apply: what we look for', 'title' => 'title', 'fields' => [
      'title' => ['Heading', 'text'], 'text' => ['Text', 'area'],
    ], 'items' => [
      ['title' => 'You direct, the tools render', 'text' => 'We want people who make shot-by-shot decisions, not people who press generate and hope.'],
      ['title' => 'You know Higgsfield inside out', 'text' => 'It is our daily tool. Show us a film where you pushed it, and tell us what you did by hand.'],
      ['title' => 'You care about continuity', 'text' => 'Same face, same light, same world across forty shots. That is the job.'],
  ]],
],
];
