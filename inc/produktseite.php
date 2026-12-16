<?php
/**
 * Produktseite 2.5.8: Varianten als Knöpfe, Kaufkasten über dem Knopf, Handy-Kaufleiste.
 * Die echte WooCommerce-Auswahlliste bleibt (versteckt) im Formular, das Woo-Skript arbeitet weiter damit.
 */

defined('ABSPATH') || exit;

/** Lieferzeit-Text in Werktage: "2–4 Werktage" > "2-4", ohne Werktag/Tag kein Datum (wir raten nichts) */
function mt_delivery_days_from_text(string $text): string
{
    if (!preg_match('/(\d{1,2})\s*(?:[-–]\s*(\d{1,2}))?\s*(?:Werktag|Arbeitstag|Tag|business day|day)/iu', $text, $m)) {
        return '';
    }
    return $m[1] . (isset($m[2]) && $m[2] !== '' ? '-' . $m[2] : '');
}

/** Preis als reiner Text im Shop-Format, z. B. "19,99 €" */
function mt_price_text(float $price): string
{
    return trim(html_entity_decode(wp_strip_all_tags(wc_price($price)), ENT_QUOTES, 'UTF-8'));
}

// Varianten-Knöpfe hinter jede Auswahlliste, Liste selbst bleibt für Woo
add_filter('woocommerce_dropdown_variation_attribute_options_html', function (string $html, array $args): string {
    if (empty($args['options']) || !($args['product'] instanceof WC_Product) || !mt_opt('variant_buttons')) {
        return $html;
    }
    $attr = (string) $args['attribute'];
    $name = $args['name'] ?: 'attribute_' . sanitize_title($attr);
    $options = $args['options'];
    $terms = taxonomy_exists($attr) ? wc_get_product_terms($args['product']->get_id(), $attr, ['fields' => 'all']) : [];
    $btns = '';
    $list = [];
    if ($terms) {
        foreach ($terms as $term) {
            if (in_array($term->slug, $options, true)) {
                $list[$term->slug] = apply_filters('woocommerce_variation_option_name', $term->name, $term, $attr, $args['product']);
            }
        }
    } else {
        foreach ($options as $opt) {
            $list[$opt] = apply_filters('woocommerce_variation_option_name', $opt, null, $attr, $args['product']);
        }
    }
    foreach ($list as $value => $label) {
        $on = (string) $args['selected'] === (string) $value;
        $btns .= '<li><button type="button" class="mt-option__value' . ($on ? ' is-on' : '') . '" data-value="' . esc_attr((string) $value) . '" aria-pressed="' . ($on ? 'true' : 'false') . '">'
            . esc_html((string) $label) . '<span class="screen-reader-text mt-option__off"> – ' . esc_html__('nicht lieferbar', 'michathemev5') . '</span></button></li>';
    }
    return '<div class="mt-variant-select">' . $html . '</div><ul class="mt-option__values" data-mt-options="' . esc_attr($name) . '" role="group" aria-label="' . esc_attr(wc_attribute_label($attr, $args['product'])) . '">' . $btns . '</ul>';
}, 20, 2);

// Kaufkasten direkt über Menge + Knopf
add_action('woocommerce_before_add_to_cart_quantity', function (): void {
    global $product;
    if (!$product instanceof WC_Product || !$product->is_purchasable() || !$product->is_in_stock()) {
        return;
    }
    $price = (float) wc_get_price_to_display($product);
    $tiers = apply_filters('mt_buybox_show_total', true, $product);
    $time = function_exists('mt_meta_text') ? (mt_meta_text($product, '_mt_delivery_time') ?: (string) mt_opt('legal_shipping_time')) : '';
    $days = (function_exists('mt_legal_plugin_active') && mt_legal_plugin_active()) ? '' : mt_delivery_days_from_text($time);
    $ship = get_page_by_path('versandkosten');
    $shipText = esc_html__('an der Kasse berechnet', 'michathemev5');
    $shipHtml = $ship ? '<a href="' . esc_url(get_permalink($ship)) . '">' . $shipText . '</a>' : $shipText;
    $priceText = mt_price_text($price);
    ?>
    <dl class="mt-buybox" data-mt-buybox data-price="<?php echo esc_attr((string) round($price * 100)); ?>" data-money="<?php echo esc_attr($priceText); ?>">
        <div><dt><?php esc_html_e('Preis', 'michathemev5'); ?></dt><dd data-mt-each><?php echo esc_html($priceText); ?></dd></div>
        <div><dt><?php esc_html_e('Versand', 'michathemev5'); ?></dt><dd><?php echo $shipHtml; // phpcs:ignore -- oben escaped ?></dd></div>
        <?php if ($tiers) : ?><div class="mt-buybox__total"><dt><?php esc_html_e('Gesamt', 'michathemev5'); ?></dt><dd data-mt-total aria-live="polite"><?php echo esc_html($priceText); ?></dd></div><?php endif; ?>
        <?php if ($days !== '') : ?><div class="mt-buybox__date" data-mt-delivery="<?php echo esc_attr($days); ?>" data-lang="<?php echo esc_attr(str_replace('_', '-', get_locale())); ?>" data-prefix="<?php esc_attr_e('voraussichtlich', 'michathemev5'); ?>" hidden><dt><?php esc_html_e('Liefertermin', 'michathemev5'); ?></dt><dd data-mt-delivery-out></dd></div><?php endif; ?>
    </dl>
    <?php
}, 5);

// feste Kaufleiste am Handy, klickt den echten Woo-Knopf
add_action('woocommerce_after_add_to_cart_form', function (): void {
    global $product;
    if (!$product instanceof WC_Product || !$product->is_purchasable() || !$product->is_in_stock()) {
        return;
    }
    echo '<div class="mt-sticky-cart" data-mt-sticky-bar><button type="button" class="button alt mt-sticky-cart__button" data-mt-sticky-buy>'
        . esc_html($product->single_add_to_cart_text()) . ' – ' . esc_html(mt_price_text((float) wc_get_price_to_display($product))) . '</button></div>';
});

add_action('wp_enqueue_scripts', function (): void {
    if (!function_exists('is_product') || !is_product()) {
        return;
    }
    $base = get_template_directory_uri() . '/assets/';
    wp_enqueue_script('mt-buybox', $base . 'mt-buybox.js', [], MT_VERSION, ['strategy' => 'defer', 'in_footer' => true]);
    wp_enqueue_script('mt-variant-buttons', $base . 'mt-variant-buttons.js', ['jquery', 'wc-add-to-cart-variation'], MT_VERSION, ['in_footer' => true]);
});
