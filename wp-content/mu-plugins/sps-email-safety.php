<?php
/**
 * Plugin Name: Simple Pest Supplies - Email Safety
 * Description: Prevents unauthorized outbound WordPress email.
 * Version: 1.0.0
 * Author: AnthraScale LLC
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Determine whether outbound email is authorized.
 */
function sps_outbound_email_is_allowed() {

    if ( ! defined( 'WP_ENVIRONMENT_TYPE' ) ) {
        return false;
    }

    if ( WP_ENVIRONMENT_TYPE !== 'production' ) {
        return false;
    }

    if ( wp_get_environment_type() !== 'production' ) {
        return false;
    }

    if ( ! defined( 'SPS_ALLOW_OUTBOUND_EMAIL' ) ) {
        return false;
    }

    return SPS_ALLOW_OUTBOUND_EMAIL === true;
}

/**
 * Block unauthorized WordPress email requests.
 */
function sps_enforce_email_safety( $return, $atts ) {

    if ( ! sps_outbound_email_is_allowed() ) {

        error_log(
            '[SPS EMAIL SAFETY] Outbound email blocked.'
        );

        return false;
    }

    return $return;
}

add_filter(
    'pre_wp_mail',
    'sps_enforce_email_safety',
    PHP_INT_MAX,
    2
);