<?php
/**
 * Startseite + Produktkarten (Schritt 2): Vorteils-Leiste, runde Kategorien, Lieferstatus.
 * Schalter kommen aus dem Katalog (MGD Tools und Customizer).
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;

// Alte Customizer-Schalter (bis 2.5.17) einmalig in den Katalog übernehmen, damit nix verloren geht
add_action('after_setup_theme', static function (): void {
    if (get_option('mt_einstellungen_migriert')) {
        return;
    }
    $mods = get_theme_mods() ?: [];
    $map = ['mt_home_usp' => 'mt-home-usp', 'mt_home_cats' => 'mt-home-categories', 'mt_card_stock' => 'mt-card-stock', 'mt_card_delivery' => 'mt-card-delivery'];
    foreach ($map as $alt => $neu) {
        if (array_key_exists($alt, $mods) && !array_key_exists($neu, $mods)) {
            set_theme_mod($neu, $mods[$alt]);
        }
    }
    update_option('mt_einstellungen_migriert', 1, false);
}, 20);

/** Vorteils-Leiste aus den Vertrauens-Hinweisen */
function mt_home_usp_html(): string
{
    if (!mt_opt('home_usp')) {
        return '';
    }
    $items = array_filter(array_map('trim', [(string) mt_opt('trust_1'), (string) mt_opt('trust_2'), (string) mt_opt('trust_3')]));
    if (!$items) {
        return '';
    }
    $check = '<svg class="mt-usp__icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>';
    $li = '';
    foreach ($items as $t) {
        $li .= '<li class="mt-usp__item">' . $check . '<span>' . esc_html($t) . '</span></li>';
    }
    return '<section class="mt-container mt-usp mt-usp--strip" aria-label="' . esc_attr__('Ihre Vorteile', 'michathemev5') . '"><ul class="mt-usp__list" role="list">' . $li . '</ul></section>';
}

/** Runde Hauptkategorien mit Bild */
function mt_home_cats_html(): string
{
    if (!mt_opt('home_categories') || !taxonomy_exists('product_cat')) {
        return '';
    }
    $terms = get_terms([
        'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'number' => 8,
        'exclude' => [(int) get_option('default_product_cat')],
        'orderby' => 'menu_order', 'order' => 'ASC',
    ]);
    if (is_wp_error($terms) || count($terms) < 2) {
        return '';
    }
    $li = '';
    foreach ($terms as $t) {
        $img = (int) get_term_meta($t->term_id, 'thumbnail_id', true);
        $pic = $img ? wp_get_attachment_image($img, 'woocommerce_thumbnail', false, ['class' => 'mt-tiles__img', 'alt' => '', 'loading' => 'lazy']) : '';
        $li .= '<li class="mt-tiles__item"><a class="mt-tiles__link" href="' . esc_url(get_term_link($t)) . '"><span class="mt-tiles__media">' . $pic . '</span><span class="mt-tiles__title">' . esc_html($t->name) . '</span></a></li>';
    }
    return '<section class="mt-container mt-tiles mt-tiles--round" aria-labelledby="mt-home-cats"><h2 id="mt-home-cats">' . esc_html__('Kategorien', 'michathemev5') . '</h2><ul class="mt-tiles__grid" role="list">' . $li . '</ul></section>';
}

// Lieferstatus auf Karten - nur echte Lagerdaten, Zeile immer da damit Preise auf einer Linie bleiben
add_action('woocommerce_after_shop_loop_item_title', static function (): void {
    global $product;
    if (!mt_opt('card_stock') || !($product instanceof WC_Product)) {
        return;
    }
    $txt = '';
    if ($product->is_in_stock() && !$product->is_on_backorder(1)) {
        $extra = trim((string) mt_opt('card_delivery'));
        $txt = '<span class="mt-card__dot" aria-hidden="true"></span>' . esc_html__('Lieferbar', 'michathemev5')
            . ($extra !== '' ? '<span class="mt-card__delivery">, ' . esc_html($extra) . '</span>' : '');
    }
    echo '<p class="mt-card__stock">' . $txt . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- oben escaped
}, 13);
