<?php
/* Small building blocks shared by the pages (same markup as the live site). */

/** Poster button that loads the real Mux player only when clicked */
function mux_lite(string $mux, string $title, string $img, string $class = 'mux-lite', string $label = '', string $query = 'autoplay=true'): string {
    $src = mux_play($mux, 'metadata-video-title=' . rawurlencode($title) . '&video-title=' . rawurlencode($title) . '&' . $query);
    $aria = 'Play ' . ($title === 'Client testimonial' ? 'client testimonial' : $title);
    $img = $img ?: mux_thumb($mux, 960);
    return '<button type="button" class="' . e($class) . '" data-src="' . e($src) . '" data-title="' . e($title) . '" aria-label="' . e($aria) . '">'
        . '<img src="' . e($img) . '" alt="' . e($title) . '" loading="lazy" decoding="async">'
        . '<span class="mux-lite-play" aria-hidden="true">▶</span>'
        . ($label ? '<span class="mux-lite-label">' . e($label) . '</span>' : '')
        . '</button>';
}

function team_grid(): string {
    $h = '<div class="team">';
    foreach (items('team') as $m) {
        $h .= '<div class="tm rv"><div class="por"><img src="' . e($m['photo'] ?? '') . '" alt="' . e($m['name'] ?? '') . '" loading="lazy"></div>'
            . '<b>' . e($m['name'] ?? '') . '</b><span>' . e($m['role'] ?? '') . '</span></div>';
    }
    return $h . '</div>';
}

/** "Talk to us" closing block on Work + About */
function end_block(string $titleKey, string $linkClass): string {
    return '<div class="end"><div class="wrap"><h2 class="dsp">' . tl($titleKey) . '</h2>'
        . '<a class="cta" href="/contact">Talk to us <span class="dot">→</span></a>'
        . '<p class="cta-line">Or <a class="' . e($linkClass) . '" href="' . te('site.calendly') . '" target="_blank" rel="noopener">book a 20 minute call</a> if you already know what you want made.</p>'
        . '</div></div>';
}

function steps_list(array $rows): string {
    $h = '<div class="steps">';
    foreach ($rows as $i => $r) {
        $h .= '<div class="step rv"><div class="k">' . sprintf('%02d', $i + 1) . '</div><h3>' . e($r['title'] ?? '') . '</h3><p>' . e($r['text'] ?? '') . '</p></div>';
    }
    return $h . '</div>';
}

/** Dial-code picker used by Contact, Book a call and Apply */
function dial_picker(string $name): string {
    return '<div class="dialbox"><span class="dialview" data-dialview>🇺🇸  +1</span>'
        . '<svg class="chev" width="10" height="6" viewBox="0 0 10 6" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="#8C877D" stroke-width="1.6" fill="none" stroke-linecap="round"/></svg>'
        . '<select name="' . e($name) . '" aria-label="Country code" data-dial></select></div>';
}
