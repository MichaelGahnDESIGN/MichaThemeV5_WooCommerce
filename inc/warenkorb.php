<?php
/**
 * Warenkorb 2.5.12: fester Kassen-Streifen am Handy fuer den klassischen Warenkorb (Shortcode).
 * Der Block-Warenkorb hat so einen Streifen schon selbst.
 *
 * @package MichaThemeV5
 */

defined('ABSPATH') || exit;

// Streifen mit Gesamt + Zur Kasse, verschwindet wenn der echte Knopf sichtbar ist > mt-buybox.js
add_action('woocommerce_after_cart', static function (): void {
    if (!function_exists('WC') || !WC()->cart || WC()->cart->is_empty() || !mt_opt('cart_bar')) {
        return;
    }
    printf(
        '<div class="mt-cart-bar" data-mt-cart-bar><div class="mt-cart-bar__sum"><span class="mt-cart-bar__label">%1$s</span><strong class="mt-cart-bar__price">%2$s</strong></div><a class="mt-cart-bar__btn" href="%3$s">%4$s</a></div>',
        esc_html__('Total', 'woocommerce'),
        wp_kses_post(WC()->cart->get_total()),
        esc_url(wc_get_checkout_url()),
        esc_html__('Proceed to checkout', 'woocommerce')
    );
});

// Leerer Block-Warenkorb: Ueberschrift + Knopf zum Shop in einen ruhigen Kasten (wie Shopware/JTL)
// Neuere Woo-Vorlagen haben schon "Zurueck zum Shop" darunter > den nehmen, sonst eigenen Knopf
add_filter('render_block', static function (string $html, array $block): string {
    if (($block['blockName'] ?? '') !== 'woocommerce/empty-cart-block' || !function_exists('wc_get_page_permalink')) {
        return $html;
    }
    $re = '~(<h2[^>]*wc-block-cart__empty-cart__title[^>]*>.*?</h2>)(\s*<div class="wp-block-buttons[^"]*">\s*<div class="wp-block-button[^"]*">.*?</div>\s*</div>)?~s';
    $out = preg_replace_callback($re, static function (array $m): string {
        $btn = !empty($m[2]) ? $m[2] : sprintf(
            '<p class="mt-cart-empty__cta"><a class="wp-element-button mt-cart-empty__btn" href="%1$s">%2$s</a></p>',
            esc_url(wc_get_page_permalink('shop')),
            esc_html__('Continue shopping', 'woocommerce')
        );
        return '<div class="mt-cart-empty">' . $m[1] . $btn . '</div>';
    }, $html, 1);
    return is_string($out) ? $out : $html;
}, 10, 2);
