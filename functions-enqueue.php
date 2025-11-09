<?php
/**
 * Add this code to your theme's functions.php file
 * This will enqueue the landing page styles
 */

function enqueue_landing_page_styles() {
    // Only load on landing page template
    if (is_page_template('page-landing.php')) {
        wp_enqueue_style(
            'landing-page-style',
            get_template_directory_uri() . '/style-landing.css',
            array(),
            '1.0.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_landing_page_styles');
