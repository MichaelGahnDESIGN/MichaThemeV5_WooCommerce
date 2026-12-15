<?php
/**
 * Seiten (Divi 5 und Elementor rendern über the_content()).
 * Normale Textseiten bekommen das Lese-Layout, Builder- und Woo-Seiten bleiben breit
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="mt-container">
    <?php while (have_posts()) : the_post(); ?>
        <?php if (mt_is_prose_page()) : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('mt-entry mt-read'); ?>>
                <div class="mt-read__main">
                    <?php echo mt_page_crumbs_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- intern escaped ?>
                    <h1 class="mt-read__title"><?php the_title(); ?></h1>
                    <div class="mt-prose" data-mt-prose><?php the_content(); ?></div>
                </div>
            </article>
        <?php else : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('mt-entry'); ?>>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endif; ?>
    <?php endwhile; ?>
</div>
<?php get_footer();
