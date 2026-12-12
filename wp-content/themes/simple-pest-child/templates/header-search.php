<?php
/**
 * Simple Pest Supplies
 * Responsive header search template.
 *
 * Developed by AnthraScale LLC.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div
    class="sps-header-search"
    <?php echo blocksy_attr_to_html( $attr ?? array() ); ?>
>
    <?php echo do_shortcode( '[sps_product_search]' ); ?>
</div>

<?php if ( isset( $device ) && 'desktop' !== $device ) : ?>

    <div class="sps-mobile-search">
        <?php
        require get_template_directory()
            . '/inc/panel-builder/header/search/view.php';
        ?>
    </div>

<?php endif; ?>