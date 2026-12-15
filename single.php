<?php
/**
 * Beiträge - Lese-Layout mit Datum, Lesezeit und großem Bild. Builder-Beiträge bleiben breit
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="mt-container">
    <?php while (have_posts()) : the_post(); ?>
        <?php if (mt_is_builder_page((int) get_the_ID())) : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('mt-entry'); ?>>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php else : ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('mt-entry mt-read'); ?>>
                <div class="mt-read__main">
                    <?php echo mt_page_crumbs_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- intern escaped ?>
                    <h1 class="mt-read__title"><?php the_title(); ?></h1>
                    <p class="mt-read__meta"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time> · <?php
                        /* translators: %d: Minuten */
                        echo esc_html(sprintf(__('%d Min. Lesezeit', 'michathemev5'), mt_read_minutes()));
                    ?></p>
                    <?php if (has_post_thumbnail()) : ?>
                        <figure class="mt-read__media"><?php the_post_thumbnail('large', ['loading' => 'eager']); ?></figure>
                    <?php endif; ?>
                    <div class="mt-prose" data-mt-prose><?php the_content(); ?></div>
                </div>
            </article>
        <?php endif; ?>
    <?php endwhile; ?>
</div>
<?php get_footer();
