<?php
/**
 * Kategorieseite (Schritt 4): Kopf mit Pfad, Titel + Anzahl, Beschreibung, Unterkategorien als Pillen,
 * Werkzeugleiste (Anzahl links, Sortierung rechts) in einer Zeile. Gilt für Shop, Kategorien, Schlagwörter und Merkmale.
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;

// Ist das eine Listen-Seite von Woo? (Shop, Kategorie, Schlagwort, Merkmal)
function mt_is_listing(): bool
{
    return function_exists('is_shop') && (is_shop() || is_product_taxonomy());
}

// Standard-Titel und -Beschreibung aus, wir bauen den Kopf selbst
add_filter('woocommerce_show_page_title', static fn (bool $show): bool => mt_is_listing() ? false : $show);
add_action('wp', static function (): void {
    if (!mt_is_listing()) {
        return;
    }
    remove_action('woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10);
    remove_action('woocommerce_archive_description', 'woocommerce_product_archive_description', 10);
    // Anzahl + Sortierung in eine Leiste packen
    add_action('woocommerce_before_shop_loop', static fn () => print '<div class="mt-toolbar">', 19);
    add_action('woocommerce_before_shop_loop', static fn () => print '</div>', 31);
});

// Anzahl der Artikel auf dieser Liste (alle Seiten zusammen)
function mt_listing_total(): int
{
    $q = $GLOBALS['wp_query'] ?? null;
    return $q instanceof WP_Query ? (int) $q->found_posts : 0;
}

// Unterkategorien: auf Kategorien die Kinder, im Shop die Hauptkategorien
function mt_listing_subcats_html(): string
{
    if (!taxonomy_exists('product_cat')) {
        return '';
    }
    $parent = 0;
    if (is_product_category()) {
        $parent = (int) get_queried_object_id();
    } elseif (!is_shop() || is_search()) {
        // Suche: keine Kategorie-Pillen, die lenken nur ab
        return '';
    }
    $terms = get_terms([
        'taxonomy' => 'product_cat', 'parent' => $parent, 'hide_empty' => true, 'number' => 24,
        'exclude' => [(int) get_option('default_product_cat')],
        'orderby' => 'menu_order', 'order' => 'ASC',
    ]);
    if (is_wp_error($terms) || !$terms) {
        return '';
    }
    $li = '';
    foreach ($terms as $t) {
        $img = (int) get_term_meta($t->term_id, 'thumbnail_id', true);
        $pic = $img ? wp_get_attachment_image($img, 'thumbnail', false, ['class' => 'mt-subcats__img', 'alt' => '', 'loading' => 'lazy']) : '';
        $li .= '<li><a class="mt-subcats__link" href="' . esc_url(get_term_link($t)) . '">' . $pic
            . '<span>' . esc_html($t->name) . '</span><span class="mt-subcats__count">' . (int) $t->count . '</span></a></li>';
    }
    return '<nav class="mt-subcats" aria-label="' . esc_attr__('Unterkategorien', 'michathemev5') . '"><ul role="list">' . $li . '</ul></nav>';
}

// Kopf der Liste: Pfad, Titel mit Anzahl, Beschreibung, Unterkategorien
function mt_listing_head_html(): string
{
    if (!mt_is_listing()) {
        return '';
    }
    ob_start();
    if (function_exists('woocommerce_breadcrumb')) {
        woocommerce_breadcrumb(['wrap_before' => '<nav class="mt-crumbs woocommerce-breadcrumb" aria-label="' . esc_attr__('Brotkrumen', 'michathemev5') . '">', 'wrap_after' => '</nav>', 'delimiter' => '<span aria-hidden="true">/</span>']);
    }
    $crumbs = (string) ob_get_clean();
    $n = mt_listing_total();
    /* translators: %s: Anzahl Artikel */
    $count = sprintf(_n('%s Artikel', '%s Artikel', $n, 'michathemev5'), number_format_i18n($n));
    $desc = '';
    if (is_product_taxonomy()) {
        $raw = term_description();
        $desc = $raw ? '<div class="mt-listing-head__desc">' . wc_format_content(wp_kses_post($raw)) . '</div>' : '';
    }
    return '<header class="mt-listing-head">' . $crumbs
        . '<div class="mt-listing-head__row"><h1 class="mt-listing-head__title">' . esc_html(woocommerce_page_title(false)) . '</h1>'
        . '<span class="mt-listing-head__count">' . esc_html($count) . '</span></div>'
        . $desc . mt_listing_subcats_html() . '</header>';
}
