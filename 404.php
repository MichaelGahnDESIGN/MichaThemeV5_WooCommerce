<?php
/**
 * Seite nicht gefunden - nie eine Sackgasse: Suche, Kategorien, beliebte Artikel
 * WordPress schickt den 404-Status selbst, hier nur Aussehen
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="mt-container mt-404">
    <p class="mt-404__num" aria-hidden="true">404</p>
    <h1><?php esc_html_e('Diese Seite gibt es nicht (mehr)', 'michathemev5'); ?></h1>
    <p class="mt-404__text"><?php esc_html_e('Vielleicht wurde sie verschoben. Such einfach, was du brauchst, oder stöbere in den Kategorien.', 'michathemev5'); ?></p>
    <div class="mt-404__search"><?php get_search_form(); ?></div>
    <?php echo mt_404_cats_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- intern escaped ?>
    <p><a class="mt-btn mt-btn--ghost" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Zur Startseite', 'michathemev5'); ?></a></p>
    <?php if (class_exists('WooCommerce')) : ?>
        <section class="mt-404__popular" aria-labelledby="mt-404-pop">
            <h2 id="mt-404-pop"><?php esc_html_e('Beliebt gerade', 'michathemev5'); ?></h2>
            <?php echo do_shortcode('[products limit="4" columns="4" orderby="popularity"]'); ?>
        </section>
    <?php endif; ?>
</div>
<?php get_footer();
