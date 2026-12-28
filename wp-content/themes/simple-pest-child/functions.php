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

/**
 * Simple Pest Supplies
 * Trust and credibility icons.
 */
function sps_trust_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'type' => 'supplies',
        ),
        $atts,
        'sps_trust_icon'
    );

    $icons = array(

        'supplies' =>
            '<path d="M12 3 3 7.5 12 12 21 7.5 12 3Z"/>
             <path d="M3 7.5V17L12 21L21 17V7.5"/>
             <path d="M12 12V21"/>
             <path d="M7.5 5.25L16.5 9.75"/>',

        'industry' =>
            '<path d="M12 22S20 18 20 10V5L12 2 4 5V10C4 18 12 22 12 22Z"/>
             <path d="M9 12L11 14L15 10"/>',

        'support' =>
            '<path d="M3 14V12A9 9 0 0 1 21 12V14"/>
             <rect x="3" y="12" width="4" height="7" rx="2"/>
             <rect x="17" y="12" width="4" height="7" rx="2"/>
             <path d="M19 19C19 21 16 22 12 22"/>',
    );

    $type = $atts['type'];

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-trust-icon">
        <svg width="40" height="40"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round"
             aria-hidden="true"
             focusable="false">'
             . $icons[ $type ] .
        '</svg>
    </span>';
}

add_shortcode(
    'sps_trust_icon',
    'sps_trust_icon_shortcode'
);

/**
 * Simple Pest Supplies
 * Dynamic WooCommerce category cards.
 *
 * Shortcode: [sps_product_categories]
 */
function sps_product_categories_shortcode() {

    if ( ! taxonomy_exists( 'product_cat' ) ) {
        return '';
    }

    $category_slugs = array(
        'insect-control',
        'rodent-control',
        'equipment',
        'safety-ppe',
        'traps-monitoring',
        'application-supplies',
    );

    ob_start();
    ?>

    <div class="sps-category-grid">

        <?php foreach ( $category_slugs as $slug ) :

            $category = get_term_by(
                'slug',
                $slug,
                'product_cat'
            );

            if ( ! $category || is_wp_error( $category ) ) {
                continue;
            }

            $category_url = get_term_link( $category );

            if ( is_wp_error( $category_url ) ) {
                continue;
            }

            $thumbnail_id = absint(
                get_term_meta(
                    $category->term_id,
                    'thumbnail_id',
                    true
                )
            );

            $image_html = $thumbnail_id
                ? wp_get_attachment_image(
                    $thumbnail_id,
                    'medium',
                    false,
                    array(
                        'class' => 'sps-category-image',
                        'alt' => '',
                        'loading' => 'lazy',
                    )
                )
                : '';

        ?>

            <a class="sps-category-card"
               href="<?php echo esc_url( $category_url ); ?>">

                <div class="sps-category-media">

                    <?php if ( $image_html ) : ?>

                        <?php echo $image_html; ?>

                    <?php else : ?>

                        <span class="sps-category-placeholder"
                              aria-hidden="true">

                            <svg width="48"
                                 height="48"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M12 3 3 7.5 12 12 21 7.5 12 3Z"/>
                                <path d="M3 7.5V17L12 21L21 17V7.5"/>
                                <path d="M12 12V21"/>

                            </svg>

                        </span>

                    <?php endif; ?>

                </div>

                <div class="sps-category-content">

                    <h3>
                        <?php echo esc_html( $category->name ); ?>
                    </h3>

                    <span class="sps-category-link">
                        Shop Category
                        <span aria-hidden="true">&rarr;</span>
                    </span>

                </div>

            </a>

        <?php endforeach; ?>

    </div>

    <?php

    return ob_get_clean();
}

add_shortcode(
    'sps_product_categories',
    'sps_product_categories_shortcode'
);

/**
 * Simple Pest Supplies - Resource card icons.
 */
function sps_resource_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'type' => 'resources',
        ),
        $atts,
        'sps_resource_icon'
    );

    $icons = array(

        'resources' => '
            <path d="M14 2H6a2 2 0 0 0-2 2v16
                a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
            <path d="M14 2v6h6"/>
            <path d="M8 13h8"/>
            <path d="M8 17h8"/>
        ',

        'support' => '
            <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
            <rect x="3" y="11" width="4" height="7" rx="2"/>
            <rect x="17" y="11" width="4" height="7" rx="2"/>
            <path d="M21 17v1a4 4 0 0 1-4 4h-5"/>
        ',

        'account' => '
            <rect x="3" y="7" width="18" height="14" rx="2"/>
            <path d="M8 7V5a2 2 0 0 1 2-2h4
                a2 2 0 0 1 2 2v2"/>
            <path d="M3 13h18"/>
            <path d="M10 13v2h4v-2"/>
        ',
    );

    $type = sanitize_key( $atts['type'] );

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-resource-icon" aria-hidden="true">
        <svg
            width="32"
            height="32"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.6"
            stroke-linecap="round"
            stroke-linejoin="round"
            focusable="false">'
            . $icons[ $type ] .
        '</svg>
    </span>';
}

add_shortcode(
    'sps_resource_icon',
    'sps_resource_icon_shortcode'
);
/**
 * Simple Pest Supplies
 * Reusable footer contact icons.
 */
function sps_footer_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'type' => 'location',
        ),
        $atts,
        'sps_footer_icon'
    );

    $icons = array(

        'location' => '
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
            <circle cx="12" cy="10" r="3"/>',

        'phone' => '
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2
            19.79 19.79 0 0 1-8.63-3.07
            19.5 19.5 0 0 1-6-6
            19.79 19.79 0 0 1-3.07-8.67
            A2 2 0 0 1 4.11 2h3
            a2 2 0 0 1 2 1.72
            c.13.96.36 1.9.69 2.81
            a2 2 0 0 1-.45 2.11L8.09 9.91
            a16 16 0 0 0 6 6l1.27-1.26
            a2 2 0 0 1 2.11-.45
            c.91.33 1.85.56 2.81.69
            A2 2 0 0 1 22 16.92Z"/>',

        'email' => '
            <rect x="2" y="4" width="20" height="16" rx="2"/>
            <path d="m2 6 10 7L22 6"/>',

        'hours' => '
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>',
    );

    $type = sanitize_key( $atts['type'] );

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-footer-icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="18"
             height="18"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.7"
             stroke-linecap="round"
             stroke-linejoin="round"
             focusable="false">'
             . $icons[ $type ] .
        '</svg>
    </span>';
}

add_shortcode(
    'sps_footer_icon',
    'sps_footer_icon_shortcode'
);

/**
 * Simple Pest Supplies
 * Complete footer contact information section.
 */
function sps_footer_contact_shortcode() {

    $contacts = array(
        'location' => 'New York',
        'phone'    => 'Business phone',
        'email'    => 'Business email',
        'hours'    => 'Business hours',
    );

    ob_start();
    ?>

    <div class="sps-footer-contact">

        <?php foreach ( $contacts as $type => $label ) : ?>

            <div class="sps-footer-contact-row">

                <?php
                echo sps_footer_icon_shortcode(
                    array( 'type' => $type )
                );
                ?>

                <span class="sps-footer-contact-text">
                    <?php echo esc_html( $label ); ?>
                </span>

            </div>

        <?php endforeach; ?>

    </div>

    <?php
    return ob_get_clean();
}

add_shortcode(
    'sps_footer_contact',
    'sps_footer_contact_shortcode'
);
/* ABOUT PAGE - CORE VALUES ICONS */

function sps_value_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'type' => 'quality',
        ),
        $atts,
        'sps_value_icon'
    );

    $type = sanitize_key( $atts['type'] );

    $icons = array(

        'quality' => '
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
            <path d="m9 12 2 2 4-4"/>
        ',

        'commitment' => '
            <path d="m11 17 2 2a1 1 0 1 0 3-3"/>
            <path d="m14 14 3 3a1 1 0 1 0 3-3l-5-5a3 3 0 0 0-4 0l-1 1a1 1 0 1 1-2-2l3-3a5 5 0 0 1 6-1l1 1"/>
            <path d="m18 3 4 4-3 5"/>
            <path d="m2 7 4-4 3 3"/>
            <path d="m2 7 3 6 5 5a1 1 0 1 0 3-3"/>
        ',

        'success' => '
            <path d="m3 17 6-6 4 4 8-8"/>
            <path d="M15 7h6v6"/>
        ',

    );

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-value-icon" aria-hidden="true">
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round"
            focusable="false">
            ' . $icons[ $type ] . '
        </svg>
    </span>';
}

add_shortcode(
    'sps_value_icon',
    'sps_value_icon_shortcode'
);
/* =========================================
   CONTACT PAGE - BUSINESS INFORMATION
========================================= */

function sps_contact_information_shortcode() {

    $items = array(
        array(
            'icon'  => 'phone',
            'title' => 'Call Us',
            'value' => 'Business phone',
        ),
        array(
            'icon'  => 'email',
            'title' => 'Email Us',
            'value' => 'Business email',
        ),
        array(
            'icon'  => 'location',
            'title' => 'Location',
            'value' => 'New York',
        ),
        array(
            'icon'  => 'hours',
            'title' => 'Business Hours',
            'value' => 'Hours to be confirmed',
        ),
    );

    ob_start();
    ?>

    <div class="sps-contact-information">

        <?php foreach ( $items as $item ) : ?>

            <div class="sps-contact-info-row">

                <div class="sps-contact-info-icon">
                    <?php
                    echo do_shortcode(
                        '[sps_footer_icon type="' .
                        esc_attr( $item['icon'] ) .
                        '"]'
                    );
                    ?>
                </div>

                <div class="sps-contact-info-content">

                    <h3>
                        <?php echo esc_html( $item['title'] ); ?>
                    </h3>

                    <p>
                        <?php echo esc_html( $item['value'] ); ?>
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <?php
    return ob_get_clean();
}

add_shortcode(
    'sps_contact_information',
    'sps_contact_information_shortcode'
);

/**
 * Customer Support SVG icons.
 *
 * Usage:
 * [sps_support_icon type="product"]
 * [sps_support_icon type="order"]
 * [sps_support_icon type="account"]
 */
function sps_support_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'type' => 'product',
        ),
        $atts,
        'sps_support_icon'
    );

    $type = sanitize_key( $atts['type'] );

    $icons = array(

        // Product package.
        'product' => '
            <path d="M12 22 3 17V7l9-5 9 5v10l-9 5Z"/>
            <path d="m3 7 9 5 9-5"/>
            <path d="M12 12v10"/>
            <path d="m7.5 4.5 9 5"/>
        ',

        // Delivery truck.
        'order' => '
            <path d="M1 3h15v13H1z"/>
            <path d="M16 8h4l3 3v5h-7"/>
            <circle cx="5.5" cy="18" r="2.5"/>
            <circle cx="18.5" cy="18" r="2.5"/>
        ',

        // Business briefcase.
        'account' => '
            <rect x="3" y="7" width="18"
                  height="14" rx="2"/>
            <path d="M8 7V5a2 2 0 0 1 2-2h4
                     a2 2 0 0 1 2 2v2"/>
            <path d="M3 13h18"/>
            <path d="M10 13v2h4v-2"/>
        ',
    );

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-support-icon" aria-hidden="true">'
        . '<svg xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                focusable="false">'
        . $icons[ $type ]
        . '</svg></span>';
}

add_shortcode(
    'sps_support_icon',
    'sps_support_icon_shortcode'
);
/**
 * Simple Pest Supplies
 * Equipment category SVG icons.
 */
function sps_equipment_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array(
            'type' => '',
        ),
        $atts,
        'sps_equipment_icon'
    );

    $type = sanitize_key( $atts['type'] );

    $icons = array(

        'sprayers' =>
            '<rect x="6" y="9" width="12" height="13" rx="3"/>
             <path d="M12 9V3h5M9 6h6M18 13h2V7h-3"/>',

        'application' =>
            '<path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 0 0 6.4-6.4l-3 3-3-3z"/>',

        'inspection' =>
            '<circle cx="10.5" cy="10.5" r="6.5"/>
             <path d="m16 16 5 5"/>',

        'safety' =>
            '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
             <path d="m9 12 2 2 4-4"/>',

        'monitoring' =>
            '<circle cx="12" cy="12" r="8"/>
             <circle cx="12" cy="12" r="3"/>
             <path d="M12 2v4M12 18v4M2 12h4M18 12h4"/>',

        'accessories' =>
            '<circle cx="12" cy="12" r="7"/>
             <circle cx="12" cy="12" r="3"/>
             <path d="M12 2v3M12 19v3M2 12h3M19 12h3
                      M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',

    );

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-equipment-icon" aria-hidden="true">'
        . '<svg xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
                focusable="false">'
        . $icons[ $type ]
        . '</svg></span>';
}

add_shortcode(
    'sps_equipment_icon',
    'sps_equipment_icon_shortcode'
);

/* =========================================
   SPS RESOURCE LIBRARY ICONS
========================================= */

function sps_resource_library_icon_shortcode( $atts ) {

    $atts = shortcode_atts(
        array( 'type' => '' ),
        $atts,
        'sps_resource_library_icon'
    );

    $type = sanitize_key( $atts['type'] );

    $icons = array(

        'labels' =>
            '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
             <path d="M14 2v6h6"/>
             <path d="M8 13h8M8 17h8"/>',

        'equipment' =>
            '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-7.8 7.8a2.1 2.1 0 0 1-3-3l7.8-7.8a6 6 0 0 1 7.9-7.9z"/>',

        'safety' =>
            '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
             <path d="m9 12 2 2 4-4"/>',

        'purchasing' =>
            '<rect x="5" y="4" width="14" height="18" rx="2"/>
             <rect x="9" y="2" width="6" height="4" rx="1"/>
             <path d="M9 11h6M9 15h6M9 19h6"/>',

        'account' =>
            '<rect x="3" y="7" width="18" height="14" rx="2"/>
             <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
             <path d="M3 13h18M10 13v2h4v-2"/>',

        'support' =>
            '<path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
             <rect x="3" y="12" width="4" height="7" rx="2"/>
             <rect x="17" y="12" width="4" height="7" rx="2"/>
             <path d="M21 19c0 2-2 3-5 3h-2"/>'
    );

    if ( ! isset( $icons[ $type ] ) ) {
        return '';
    }

    return '<span class="sps-equipment-icon sps-resource-library-icon" aria-hidden="true">'
        . '<svg xmlns="http://www.w3.org/2000/svg"
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
                focusable="false">'
        . $icons[ $type ]
        . '</svg></span>';
}

add_shortcode(
    'sps_resource_library_icon',
    'sps_resource_library_icon_shortcode'
);


/**
 * Load responsive quantity management on the WooCommerce cart.
 *
 * Defect reference: SPS-DEF-003.
 */
function sps_enqueue_cart_quantity() {

    if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
        return;
    }

    $relative_path = '/assets/js/cart-quantity.js';

    $script_path = get_stylesheet_directory()
        . $relative_path;

    if ( ! is_readable( $script_path ) ) {
        return;
    }

    wp_enqueue_script(
        'sps-cart-quantity',
        get_stylesheet_directory_uri() . $relative_path,
        array( 'jquery' ),
        filemtime( $script_path ),
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    'sps_enqueue_cart_quantity',
    30
);
