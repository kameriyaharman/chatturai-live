<?php
// Same questions (and Google Form entry IDs) as the "AI Filmmaker — Chatturai" Google Form.
return [
  'name'       => ['entry' => 848863078,  'label' => 'Full name', 'type' => 'text', 'auto' => 'name'],
  'whatsapp'   => ['entry' => 230679498,  'label' => 'WhatsApp number', 'type' => 'tel', 'auto' => 'tel', 'hint' => 'We will contact you here, so please check it is correct.'],
  'email'      => ['entry' => 1702946881, 'label' => 'Email', 'type' => 'email', 'auto' => 'email'],
  'city'       => ['entry' => 299754602,  'label' => 'Which city do you currently live in?', 'type' => 'text', 'auto' => 'address-level2'],
  'delhi'      => ['entry' => 25567441,   'label' => 'This is a full time, on site role at our Delhi office. Can you work from Delhi?',
                   'opts' => ['Yes, I am already in Delhi NCR', 'Yes, I am willing to relocate', 'No']],
  'portfolio'  => ['entry' => 617912328,  'label' => 'Paste your portfolio link', 'type' => 'url',
                   'hint' => 'Google Drive, YouTube, Vimeo, Instagram or your own website, anything works. Please make sure the link is open to everyone. We cannot review links we are unable to open.'],
  'higgsfield' => ['entry' => 1018557488, 'label' => 'How well do you know Higgsfield?',
                   'opts' => ['Never used it', 'Tried it a few times', 'Use it regularly', 'Use it daily and know most of its tools']],
  'video'      => ['entry' => 552479118,  'label' => 'Share a link to one video you made mostly using Higgsfield', 'type' => 'url',
                   'hint' => 'A single video, not a full showreel. Make sure this link is open too.'],
  'role'       => ['entry' => 929622069,  'label' => 'What exactly did you do on that video? Which parts were AI generated and which parts were you?', 'long' => true,
                   'hint' => 'A few honest lines are enough. We are trying to understand your actual hand in it.'],
  'experience' => ['entry' => 1805027709, 'label' => 'How long have you been making AI videos?',
                   'opts' => ['Less than 6 months', '6 months to 1 year', '1 to 2 years', 'More than 2 years']],
  'salary'     => ['entry' => 920290549,  'label' => 'The monthly salary for this role would be ₹30,000 to ₹40,000, depending on the quality of your work. Does that work for you?',
                   'opts' => ['Yes, that works for me', 'No, that is below what I can consider']],
];
