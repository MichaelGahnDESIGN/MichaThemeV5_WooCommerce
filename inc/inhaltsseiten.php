<?php
/**
 * Inhaltsseiten, Beiträge und 404 - ruhiges Lese-Layout (2.5.15)
 * Page-Builder-Seiten (Divi, Elementor) und Woo-Seiten bleiben wie sie sind
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;

/** Seite mit Page-Builder gebaut? Dann kein Lese-Layout, der Builder braucht die volle Breite */
function mt_is_builder_page(int $id): bool
{
    if (function_exists('et_pb_is_pagebuilder_used') && et_pb_is_pagebuilder_used($id)) {
        return true;
    }
    if (get_post_meta($id, '_elementor_edit_mode', true) === 'builder') {
        return true;
    }
    $c = (string) get_post_field('post_content', $id);
    // Divi 5 speichert als Blöcke wp:divi/..., Divi 4 als Shortcodes
    return str_contains($c, '<!-- wp:divi/') || str_contains($c, '[et_pb_');
}

/** Normale Textseite? (keine Woo-Seite, kein Builder) */
function mt_is_prose_page(): bool
{
    if (!is_page()) {
        return false;
    }
    if (function_exists('is_woocommerce') && (is_cart() || is_checkout() || is_account_page() || is_woocommerce())) {
        return false;
    }
    return !mt_is_builder_page((int) get_the_ID());
}

/** Brotkrumen für Seiten und Beiträge: Startseite / Eltern / Titel */
function mt_page_crumbs_html(): string
{
    $id = (int) get_the_ID();
    $parts = ['<a href="' . esc_url(home_url('/')) . '">' . esc_html__('Startseite', 'michathemev5') . '</a>'];
    if (is_singular('post')) {
        $blog = (int) get_option('page_for_posts');
        if ($blog) {
            $parts[] = '<a href="' . esc_url(get_permalink($blog)) . '">' . esc_html(get_the_title($blog)) . '</a>';
        }
    } else {
        foreach (array_reverse(get_post_ancestors($id)) as $a) {
            $parts[] = '<a href="' . esc_url(get_permalink($a)) . '">' . esc_html(get_the_title($a)) . '</a>';
        }
    }
    $parts[] = '<span aria-current="page">' . esc_html(get_the_title($id)) . '</span>';
    return '<nav class="mt-crumbs" aria-label="' . esc_attr__('Brotkrumen', 'michathemev5') . '">' . implode('<span aria-hidden="true">/</span>', $parts) . '</nav>';
}

/** Lesezeit in Minuten (200 Wörter pro Minute, mindestens 1) */
function mt_read_minutes(): int
{
    $words = str_word_count(wp_strip_all_tags((string) get_post_field('post_content', (int) get_the_ID())));
    return max(1, (int) ceil($words / 200));
}

/** Hauptkategorien als Pillen für die 404 */
function mt_404_cats_html(): string
{
    if (!taxonomy_exists('product_cat')) {
        return '';
    }
    $terms = get_terms([
        'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'number' => 6,
        'exclude' => [(int) get_option('default_product_cat')], 'orderby' => 'menu_order', 'order' => 'ASC',
    ]);
    if (is_wp_error($terms) || !$terms) {
        return '';
    }
    $li = '';
    foreach ($terms as $t) {
        $li .= '<li><a href="' . esc_url(get_term_link($t)) . '">' . esc_html($t->name) . '</a></li>';
    }
    return '<nav class="mt-404__cats" aria-label="' . esc_attr__('Kategorien', 'michathemev5') . '"><ul role="list">' . $li . '</ul></nav>';
}
