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
        filemtime( get_stylesheet_directory() . '/style.css' )
    );

}

add_action( 'wp_enqueue_scripts', 'sps_enqueue_styles', 20 );

/**
 * Simple Pest Supplies
 * Custom WooCommerce product search.
 *
 * Shortcode: [sps_product_search]
 */
function sps_product_search_shortcode() {

    ob_start();
    ?>

    <form
        class="sps-product-search"
        role="search"
        method="get"
        action="<?php echo esc_url( home_url( '/' ) ); ?>"
    >

        <input
            type="search"
            class="sps-search-input"
            name="s"
            placeholder="Search products, equipment, or supplies..."
            aria-label="Search products"
            value="<?php echo esc_attr( get_search_query( false ) ); ?>"
            required
        />

        <input
            type="hidden"
            name="post_type"
            value="product"
        />

        <button
            type="submit"
            class="sps-search-button"
            aria-label="Submit product search"
        >
            <svg
                width="20"
                height="20"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 5 5"/>
            </svg>
        </button>

    </form>

    <?php
    return ob_get_clean();
}

add_shortcode(
    'sps_product_search',
    'sps_product_search_shortcode'
);

/**
 * Simple Pest Supplies
 * Register the custom Blocksy header search template.
 */
function sps_header_search_template( $view_path ) {

    $custom_template = get_stylesheet_directory()
        . '/templates/header-search.php';

    if ( is_readable( $custom_template ) ) {
        return $custom_template;
    }

    return $view_path;
}

add_filter(
    'blocksy:header:item-view-path:search',
    'sps_header_search_template',
    10,
    1
);