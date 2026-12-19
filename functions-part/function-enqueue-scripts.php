<?php
/**
 * Enqueue scripts and styles.
 */
function edora_scripts() {

    $template   = get_page_template_slug(get_queried_object_id());
    $theme_uri  = get_template_directory_uri();
    $version    = time();

    /* ======================
     * Styles
     * ====================== */

    wp_enqueue_style('edora-style', get_stylesheet_uri(), [], $version);
    wp_style_add_data('edora-style', 'rtl', 'replace');

    wp_enqueue_style('foundation', $theme_uri . '/assets/css/foundation.css', [], $version);
    wp_enqueue_style('slick-style', $theme_uri . '/assets/css/slick.min.css', [], $version);
    wp_enqueue_style('fancybox', $theme_uri . '/assets/css/jquery.fancybox.min.css', [], $version);
    wp_enqueue_style('aos-css', $theme_uri . '/assets/css/aos.css', [], $version);
    wp_enqueue_style('custom-style', $theme_uri . '/css/custom.css', [], $version);

    /* ======================
     * Core JS
     * ====================== */

    wp_enqueue_script('jquery');

    wp_enqueue_script('lottie-interactive-js', get_template_directory_uri() . '/assets/js/lottie-interactivity.min.js', ['jquery'], $version,true);
    	// lottie js
	wp_enqueue_script('lottie-min-js', get_template_directory_uri() . '/assets/js/lottie.min.js', ['jquery'], $version,true);

	wp_enqueue_script('lottie-player-js', get_template_directory_uri() . '/assets/js/lottie-player.js', ['jquery'], $version,true);
    wp_enqueue_script(
        'slick',
        $theme_uri . '/assets/js/slick.js',
        ['jquery'],
        $version,
        true
    );

    wp_enqueue_script(
        'foundationjs',
        $theme_uri . '/assets/js/foundation.js',
        ['jquery'],
        $version,
        true
    );

    wp_enqueue_script(
        'aos-js',
        $theme_uri . '/assets/js/aos.js',
        [],
        $version,
        true
    );

    wp_enqueue_script(
        'fancy-js',
        $theme_uri . '/assets/js/jquery.fancybox.min.js',
        ['jquery'],
        $version,
        true
    );

    /* ======================
     * jQuery UI (conditional)
     * ====================== */

    if (is_page()) {
        wp_enqueue_script('jquery-ui-accordion');
        wp_enqueue_script('jquery-ui-tabs');
    }

    /* ======================
     * GSAP (Template-specific)
     * ====================== */
    
    if ($template === 'templates/template-a-propos.php') {
        wp_enqueue_script(
            'gsap',
            $theme_uri . '/assets/js/gsap.min.js',
            [],
            $version,
            true
        );

        wp_enqueue_script(
            'gsap-scrolltrigger',
            $theme_uri . '/assets/js/ScrollTrigger.min.js',
            ['gsap'],
            $version,
            true
        );
    }

    /* ======================
     * Custom JS
     * ====================== */

    wp_enqueue_script(
        'custom',
        $theme_uri . '/assets/js/custom.js',
        ['jquery', 'slick'],
        $version,
        true
    );

    wp_localize_script('custom', 'js_object', [
        'ajax_url'     => admin_url('admin-ajax.php'),
        'theme_path'   => $theme_uri,
        'template_url'=> $theme_uri
    ]);
}
// Enqueue scripts for frontend
add_action('wp_enqueue_scripts', 'edora_scripts');


function edora_defer_scripts($tag, $handle) {

    $defer_scripts = [
        'slick',
        'foundationjs',
        'aos-js',
        'fancy-js',
        'gsap',
        'gsap-scrolltrigger',
        'custom'
    ];

    if (in_array($handle, $defer_scripts, true)) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'edora_defer_scripts', 10, 2);
