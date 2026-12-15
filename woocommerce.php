<?php
/**
 * Rahmen für alle WooCommerce-Seiten.
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="mt-container mt-woo">
    <?php echo mt_listing_head_html(); // Kategorie-Kopf, nur auf Listen ?>
    <?php woocommerce_content(); ?>
</div>
<?php get_footer();
