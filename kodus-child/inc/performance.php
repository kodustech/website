<?php
/**
 * Front-end performance for retro pages (home, pricing, blog posts, ...).
 *
 * - Self-hosted fonts: @font-face is inlined in <head> and the fonts used above
 *   the fold are preloaded. Replaces the render-blocking Google Fonts CSS and
 *   kodus-font-pixel.css requests.
 * - Third-party tags (GTM and everything it loads, Meta Pixel) start after the
 *   first interaction, or once the page has been idle for a few seconds, so
 *   they never compete with the first render. Nothing is removed: every
 *   tracker still fires for every visitor who stays on the page.
 * - cal.com embed.js loads when a visitor points at, focuses or clicks a
 *   [data-cal-link] element instead of on every page view.
 *
 * The HTML rewrites that need the full page (dedupe GTM snippets coming from
 * Elementor custom code and Site Kit, swap the cal.com snippet, ...) run in
 * kodus_add_lazy_loading() in functions.php; the pieces they inject live here.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Self-hosted font files (latin + latin-ext subsets, variable weight). Same
 * files Google Fonts served for Inter / JetBrains Mono 400-700.
 */
function kodus_font_faces_css() {
    $base = esc_url(get_stylesheet_directory_uri() . '/assets/fonts/');
    $latin = 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
    $latin_ext = 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF';

    $faces = [
        ['Inter', 'Inter-latin-ext.woff2', $latin_ext],
        ['Inter', 'Inter-latin.woff2', $latin],
        ['JetBrains Mono', 'JetBrainsMono-latin-ext.woff2', $latin_ext],
        ['JetBrains Mono', 'JetBrainsMono-latin.woff2', $latin],
    ];

    $css = '';
    foreach ($faces as $face) {
        $css .= sprintf(
            "@font-face{font-family:'%s';font-style:normal;font-weight:400 700;font-display:swap;src:url(%s%s) format('woff2');unicode-range:%s}",
            $face[0],
            $base,
            $face[1],
            $face[2]
        );
    }

    // Kodus Pixel (display face) + its line-height overrides. Same rules as
    // assets/css/kodus-font-pixel.css, inlined so the H1 never waits on a
    // stylesheet request.
    // The woff2 itself (3.7 KB) is embedded as a data: URI: it sets the H1,
    // usually the LCP element, and if it arrived after first paint the
    // headline would re-wrap (size-adjust 138%) and push the hero down.
    $pixel_path = get_stylesheet_directory() . '/assets/css/kodus-font-pixel.css';
    $pixel = is_readable($pixel_path) ? (string) file_get_contents($pixel_path) : '';
    if ($pixel !== '') {
        $woff2 = get_stylesheet_directory() . '/assets/fonts/KodusPixel-Regular.woff2';
        if (is_readable($woff2)) {
            $data = 'data:font/woff2;base64,' . base64_encode((string) file_get_contents($woff2));
            $pixel = str_replace("url('../fonts/KodusPixel-Regular.woff2')", "url(" . $data . ")", $pixel);
            // Nothing to wait for over the network, so hold the text for the
            // few ms it takes to decode instead of painting Georgia first.
            $pixel = str_replace('font-display: swap;', 'font-display: block;', $pixel);
        }
        $pixel = str_replace("url('../fonts/", "url('" . $base, $pixel);
        $pixel = preg_replace('!/\*.*?\*/!s', '', $pixel);
        $pixel = preg_replace('/\s+/', ' ', $pixel);
        $pixel = str_replace([' {', '{ ', ' }', '; ', ': ', ', '], ['{', '{', '}', ';', ':', ','], $pixel);
        $css .= trim($pixel);
    }

    return $css;
}

add_action('wp_head', 'kodus_output_fonts', 1);
function kodus_output_fonts() {
    if (!kodus_is_retro_page()) {
        return;
    }
    $base = get_stylesheet_directory_uri() . '/assets/fonts/';
    // Inter is the body face (pricing LCP is a paragraph); JetBrains Mono is
    // the nav/UI face. Kodus Pixel needs no request (embedded below).
    foreach (['Inter-latin.woff2', 'JetBrainsMono-latin.woff2'] as $file) {
        printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($base . $file));
    }
    echo '<style id="kodus-fonts">' . kodus_font_faces_css() . "</style>\n";
    // Start decoding the embedded Kodus Pixel now, while the rest of the HTML
    // is still arriving. Left to the first layout, it lands a frame late and
    // the H1 re-wraps (CLS).
    echo "<script>document.fonts&&document.fonts.load&&document.fonts.load('1em \"Kodus Pixel\"');</script>\n";
}

/**
 * Small stylesheets that would otherwise be a render-blocking request: inline
 * them. Returns [handle => file] for the current page.
 */
function kodus_inlined_styles() {
    $styles = [];
    if (is_singular('post')) {
        $styles['kodus-toc'] = 'kodus-toc.css';
    }
    return $styles;
}

add_action('wp_head', 'kodus_output_inlined_styles', 8);
function kodus_output_inlined_styles() {
    if (!kodus_is_retro_page()) {
        return;
    }
    foreach (kodus_inlined_styles() as $handle => $file) {
        $path = get_stylesheet_directory() . '/assets/css/' . $file;
        if (!is_readable($path)) {
            continue;
        }
        $css = (string) file_get_contents($path);
        $css = preg_replace('!/\*.*?\*/!s', '', $css);
        $css = preg_replace('/\s+/', ' ', $css);
        printf('<style id="%s-inline">%s</style>' . "\n", esc_attr($handle), trim($css));
    }
}

/**
 * One loader for every tag that used to start on page load: GTM (GA4, PostHog,
 * Clarity, Twitter, Meta CAPI param builder, Apollo, ...) and the Meta Pixel
 * base code. fbq()/gtag()/dataLayer are defined up front, so anything that
 * calls them early is queued and replayed when the real libraries arrive.
 *
 * Start triggers: first scroll / pointer / touch / key / wheel event, or ~5s
 * after window load (when the main thread is idle), whichever comes first.
 */
function kodus_third_party_loader_script() {
    $gtm_id = 'GTM-KN2J57G';
    $pixel_id = '1152094854208621';

    return "<script id=\"kodus-tags\">(function(w,d){"
        . "w.dataLayer=w.dataLayer||[];w.gtag=w.gtag||function(){w.dataLayer.push(arguments);};"
        . "if(!w.fbq){var n=w.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments);};if(!w._fbq)w._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];}"
        . "w.fbq('init','{$pixel_id}');w.fbq('track','PageView');"
        . "var started=false,evs=['scroll','pointerdown','pointermove','touchstart','keydown','wheel'];"
        . "function add(src){var s=d.createElement('script');s.async=true;s.src=src;d.head.appendChild(s);}"
        . "function start(){if(started)return;started=true;evs.forEach(function(e){w.removeEventListener(e,start,{passive:true});});"
        . "w.dataLayer.push({'gtm.start':Date.now(),event:'gtm.js'});"
        . "add('https://www.googletagmanager.com/gtm.js?id={$gtm_id}');"
        . "add('https://connect.facebook.net/en_US/fbevents.js');}"
        . "w.kodusStartTags=start;"
        . "evs.forEach(function(e){w.addEventListener(e,start,{passive:true});});"
        . "function idle(){setTimeout(function(){(w.requestIdleCallback||function(f){setTimeout(f,1);})(start,{timeout:2000});},5000);}"
        . "if(d.readyState==='complete')idle();else w.addEventListener('load',idle);"
        . "})(window,document);</script>"
        . '<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id=' . $pixel_id . '&amp;ev=PageView&amp;noscript=1"></noscript>';
}

/**
 * cal.com embed, loaded on intent. Same global Cal() API and queue as the
 * official snippet; embed.js is only fetched when a visitor hovers, touches,
 * focuses or clicks a [data-cal-link] element. A click that lands before the
 * library is ready is replayed once it loads, so the booking modal still opens.
 */
function kodus_lazy_cal_script() {
    return "<script id=\"kodus-cal\">(function(w,d){"
        . "var src='https://cal.com/embed.js',loading=false,ready=false,cbs=[];"
        . "function p(a,ar){a.q.push(ar);}"
        . "w.Cal=w.Cal||function(){var cal=w.Cal,ar=arguments;if(!cal.loaded){cal.ns={};cal.q=cal.q||[];cal.loaded=true;}"
        . "if(ar[0]==='init'){var api=function(){p(api,arguments);};var ns=ar[1];api.q=api.q||[];typeof ns==='string'?(cal.ns[ns]=api)&&p(api,ar):p(cal,ar);return;}p(cal,ar);};"
        . "function load(cb){if(cb)cbs.push(cb);if(ready){while(cbs.length)cbs.shift()();return;}if(loading)return;loading=true;"
        . "var s=d.createElement('script');s.async=true;s.src=src;s.onload=function(){ready=true;while(cbs.length)cbs.shift()();};d.head.appendChild(s);}"
        . "function calEl(t){return t&&t.closest?t.closest('[data-cal-link]'):null;}"
        . "w.Cal('init');"
        . "['pointerover','touchstart','focusin'].forEach(function(e){d.addEventListener(e,function(ev){if(calEl(ev.target))load();},{passive:true});});"
        . "d.addEventListener('click',function(ev){var el=calEl(ev.target);if(!el||ready)return;ev.preventDefault();ev.stopImmediatePropagation();"
        . "load(function(){setTimeout(function(){el.click();},0);});},true);"
        . "})(window,document);</script>";
}
