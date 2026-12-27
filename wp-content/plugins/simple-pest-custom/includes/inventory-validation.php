<?php
/**
 * Server-side inventory validation for classic WooCommerce
 * cart quantity updates.
 *
 * @package Simple_Pest_Custom
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether a quantity is finite and non-negative.
 *
 * @param mixed $quantity Quantity to validate.
 * @return bool
 */
function sps_inventory_valid_quantity( $quantity ) {
    return is_numeric( $quantity )
        && is_finite( (float) $quantity )
        && (float) $quantity >= 0;
}

/**
 * Identify the current shopper's pending order.
 *
 * Mirrors WooCommerce's native reservation exclusion.
 *
 * @param object|null $session WooCommerce session.
 * @return int
 */
function sps_inventory_current_order_id( $session ) {
    if ( ! is_object( $session ) || ! is_callable( array( $session, 'get' ) ) ) {
        return 0;
    }

    $pending_order = absint(
        $session->get( 'order_awaiting_payment', 0 )
    );

    if ( $pending_order > 0 ) {
        return $pending_order;
    }

    return absint(
        $session->get( 'store_api_draft_order', 0 )
    );
}

/**
 * Add a customer-facing validation error.
 *
 * @param string $message Error message.
 * @return false
 */
function sps_inventory_reject( $message ) {
    wc_add_notice( $message, 'error' );

    return false;
}

/**
 * Validate a classic cart quantity update.
 *
 * Increases are evaluated against actual current cart
 * quantities, not proposed future reductions.
 *
 * This function does not modify the cart or product stock.
 *
 * @param bool      $passed Existing validation result.
 * @param string    $cart_item_key Cart item identifier.
 * @param array     $values Current cart item.
 * @param int|float $quantity Requested quantity.
 * @return bool
 */
function sps_inventory_validate_cart_update(
    $passed,
    $cart_item_key,
    $values,
    $quantity
) {
    // Never override a previous validation failure.
    if ( ! $passed ) {
        return false;
    }

    if (
        ! is_array( $values )
        || ! isset( $values['quantity'] )
        || ! sps_inventory_valid_quantity( $quantity )
        || ! sps_inventory_valid_quantity( $values['quantity'] )
    ) {
        return sps_inventory_reject(
            __( 'Unable to validate the requested cart quantity. Please refresh your cart and try again.', 'simple-pest-custom' )
        );
    }

    $requested = (float) $quantity;
    $previous  = (float) $values['quantity'];

    // Preserve removals and corrective reductions.
    // Native WooCommerce checkout validation remains active.
    if ( $requested <= $previous ) {
        return $passed;
    }

    $product = $values['data'] ?? null;

    if ( ! $product instanceof WC_Product ) {
        return sps_inventory_reject(
            __( 'Unable to verify product inventory. Please refresh your cart and try again.', 'simple-pest-custom' )
        );
    }

    if ( $product->is_sold_individually() && $requested > 1 ) {
        return sps_inventory_reject(
            __( 'This product can only be purchased individually.', 'simple-pest-custom' )
        );
    }

    if ( ! $product->is_in_stock() ) {
        return sps_inventory_reject(
            sprintf(
                __( '"%s" is currently out of stock.', 'simple-pest-custom' ),
                wp_strip_all_tags( $product->get_name() )
            )
        );
    }

    $woocommerce = WC();

    if (
        ! is_object( $woocommerce )
        || ! isset( $woocommerce->cart )
        || ! $woocommerce->cart instanceof WC_Cart
    ) {
        return sps_inventory_reject(
            __( 'Unable to verify your cart inventory. Please try again.', 'simple-pest-custom' )
        );
    }

    $cart = $woocommerce->cart->get_cart();

    if (
        ! is_array( $cart )
        || ! isset( $cart[ $cart_item_key ] )
    ) {
        return sps_inventory_reject(
            __( 'Your cart has changed. Please refresh it and try again.', 'simple-pest-custom' )
        );
    }

    $managed_id = absint( $product->get_stock_managed_by_id() );

    if ( 0 === $managed_id ) {
        return sps_inventory_reject(
            __( 'Unable to identify product inventory.', 'simple-pest-custom' )
        );
    }

    $required = $requested;
    $limited_products = array();

    if ( $product->managing_stock() && ! $product->backorders_allowed() ) {
        $limited_products[] = $product;
    }

    // Aggregate actual quantities sharing the same stock.
    foreach ( $cart as $key => $item ) {
        if ( $key === $cart_item_key ) {
            continue;
        }

        $other_product = $item['data'] ?? null;

        if ( ! $other_product instanceof WC_Product ) {
            return sps_inventory_reject(
                __( 'Unable to verify all cart items. Please refresh your cart.', 'simple-pest-custom' )
            );
        }

        if (
            absint( $other_product->get_stock_managed_by_id() )
            !== $managed_id
        ) {
            continue;
        }

        if (
            ! isset( $item['quantity'] )
            || ! sps_inventory_valid_quantity( $item['quantity'] )
        ) {
            return sps_inventory_reject(
                __( 'Unable to verify shared inventory quantities.', 'simple-pest-custom' )
            );
        }

        $required += (float) $item['quantity'];

        if (
            $other_product->managing_stock()
            && ! $other_product->backorders_allowed()
        ) {
            $limited_products[] = $other_product;
        }
    }

    if ( ! is_finite( $required ) ) {
        return sps_inventory_reject(
            __( 'The requested inventory quantity is invalid.', 'simple-pest-custom' )
        );
    }

    // Preserve unmanaged inventory and authorized backorders
    // when no cart item sharing this stock imposes a limit.
    if ( empty( $limited_products ) ) {
        return $passed;
    }

    $order_id = sps_inventory_current_order_id(
        $woocommerce->session ?? null
    );

    foreach ( $limited_products as $limited_product ) {
        $stock = $limited_product->get_stock_quantity();

        $held = wc_get_held_stock_quantity(
            $limited_product,
            $order_id
        );

        if (
            ! is_numeric( $stock )
            || ! is_finite( (float) $stock )
            || ! sps_inventory_valid_quantity( $held )
        ) {
            return sps_inventory_reject(
                __( 'Inventory availability could not be verified. Please try again.', 'simple-pest-custom' )
            );
        }

        $available = max(
            0,
            (float) $stock - (float) $held
        );

        if ( $required > $available ) {
            return sps_inventory_reject(
                sprintf(
                    __( 'Insufficient inventory for "%1$s". Available stock: %2$s. Please reduce your requested quantity.', 'simple-pest-custom' ),
                    wp_strip_all_tags( $limited_product->get_name() ),
                    wc_format_stock_quantity_for_display(
                        $available,
                        $limited_product
                    )
                )
            );
        }
    }

    return $passed;
}

/**
 * Verify actual cart stock after accepted classic cart updates.
 *
 * Uses native WooCommerce stock validation. This function
 * reports inventory discrepancies without changing quantities,
 * removing products, or modifying stock.
 *
 * @param bool $cart_updated Existing cart update result.
 * @return bool Original cart update result.
 */
function sps_inventory_verify_resulting_cart( $cart_updated ) {
    if ( ! $cart_updated ) {
        return $cart_updated;
    }

    $woocommerce = WC();

    if (
        ! is_object( $woocommerce )
        || ! isset( $woocommerce->cart )
        || ! $woocommerce->cart instanceof WC_Cart
    ) {
        $message = __(
            'Unable to verify the updated cart inventory. Please refresh your cart before continuing.',
            'simple-pest-custom'
        );

        if ( ! wc_has_notice( $message, 'error' ) ) {
            wc_add_notice( $message, 'error' );
        }

        return $cart_updated;
    }

    if ( $woocommerce->cart->is_empty() ) {
        return $cart_updated;
    }

    $result = $woocommerce->cart->check_cart_item_stock();

    if ( is_wp_error( $result ) ) {
        foreach ( $result->get_error_messages() as $message ) {
            if ( ! wc_has_notice( $message, 'error' ) ) {
                wc_add_notice( $message, 'error' );
            }
        }
    } elseif ( true !== $result ) {
        $message = __(
            'Cart inventory could not be confirmed. Please review your cart before continuing.',
            'simple-pest-custom'
        );

        if ( ! wc_has_notice( $message, 'error' ) ) {
            wc_add_notice( $message, 'error' );
        }
    }

    // Preserve native totals calculation and session updates.
    // Native checkout validation remains responsible for
    // rejecting invalid inventory at checkout.
    return $cart_updated;
}
