<?php
/**
 * Plugin Name: Simple Pest Custom
 * Description: Custom business functionality for Simple Pest Supplies.
 * Version: 1.0.0
 * Author: AnthraScale LLC
 * Requires PHP: 8.0
 * Requires Plugins: woocommerce
 * Text Domain: simple-pest-custom
 */

defined( 'ABSPATH' ) || exit;

define( 'SPS_CUSTOM_VERSION', '1.0.0' );
define( 'SPS_CUSTOM_FILE', __FILE__ );
define( 'SPS_CUSTOM_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Initialize custom inventory protection after plugins load.
 *
 * Keep WooCommerce responsible for cart mutation, session
 * persistence, stock reservation and checkout validation.
 *
 * @return void
 */
function sps_custom_initialize_inventory() {
    static $initialized = false;

    if ( $initialized ) {
        return;
    }

    // Do not register inventory hooks without WooCommerce.
    if (
        ! class_exists( 'WooCommerce' )
        || ! class_exists( 'WC_Product' )
        || ! class_exists( 'WC_Cart' )
        || ! function_exists( 'WC' )
        || ! function_exists( 'wc_get_held_stock_quantity' )
        || ! method_exists( 'WC_Cart', 'check_cart_item_stock' )
    ) {
        return;
    }

    require_once SPS_CUSTOM_PATH . 'includes/inventory-validation.php';

    add_filter(
        'woocommerce_update_cart_validation',
        'sps_inventory_validate_cart_update',
        PHP_INT_MAX,
        4
    );

    add_filter(
        'woocommerce_update_cart_action_cart_updated',
        'sps_inventory_verify_resulting_cart',
        PHP_INT_MAX,
        1
    );

    $initialized = true;
}

add_action(
    'plugins_loaded',
    'sps_custom_initialize_inventory',
    20,
    0
);
