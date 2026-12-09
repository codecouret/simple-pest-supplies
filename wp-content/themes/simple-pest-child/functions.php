<?php
/**
 * Simple Pest Supplies
 * Custom child theme functionality.
 *
 * Developed by AnthraScale LLC.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Load the child theme stylesheet.
 */
function sps_enqueue_styles() {

    wp_enqueue_style(
        'sps-child-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

}

add_action( 'wp_enqueue_scripts', 'sps_enqueue_styles', 20 );