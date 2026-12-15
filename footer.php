<?php
/**
 * Fußbereich.
 *
 * @package MichaThemeV5
 */
defined('ABSPATH') || exit;
?>
</main>
<?php
$trust = array_filter([mt_opt('trust_1'), mt_opt('trust_2'), mt_opt('trust_3')]);
// Zahlungsarten als schlichte Schilder, Liste aus den Einstellungen (leer = aus)
$mtPay = mt_opt('footer_payment') ? array_slice(array_values(array_filter(array_map('trim', explode(',', (string) mt_opt('footer_payment_list'))))), 0, 12) : [];
$mtNote = mt_legal_plugin_active() ? '' : trim((string) mt_opt('legal_price_note'));
$mtWoo = function_exists('wc_get_page_permalink');
?>
<footer class="site-footer" role="contentinfo">
    <?php if (mt_opt('footer_trust') && $trust) : ?>
        <section class="mt-ftrust" aria-label="Unsere Versprechen">
            <ul class="mt-trust"><?php foreach ($trust as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
        </section>
    <?php endif; ?>
    <div class="site-footer__inner">
        <div class="mt-fcols">
            <div class="mt-fbrand">
                <p class="mt-fbrand__name"><?php bloginfo('name'); ?></p>
                <?php if (get_bloginfo('description') !== '') : ?><p class="mt-fbrand__text"><?php bloginfo('description'); ?></p><?php endif; ?>
            </div>
            <?php if ($mtWoo) : ?>
                <details class="mt-fcol" open data-mt-fcol>
                    <summary><?php esc_html_e('Shop', 'michathemev5'); ?></summary>
                    <ul class="mt-flinks">
                        <li><a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Alle Produkte', 'michathemev5'); ?></a></li>
                        <li><a href="<?php echo esc_url(wc_get_page_permalink('cart')); ?>"><?php esc_html_e('Warenkorb', 'michathemev5'); ?></a></li>
                        <li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php esc_html_e('Mein Konto', 'michathemev5'); ?></a></li>
                    </ul>
                </details>
            <?php endif; ?>
            <details class="mt-fcol" open data-mt-fcol>
                <summary><?php esc_html_e('Service und Rechtliches', 'michathemev5'); ?></summary>
                <nav aria-label="Rechtliches">
                    <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'menu_class' => 'mt-menu mt-menu--footer', 'fallback_cb' => false]); ?>
                    <?php $mtLegal = mt_legal_footer_items(); if ($mtLegal || mt_opt('legal_consent_button')) : ?>
                        <ul class="mt-menu mt-menu--footer mt-legal-links">
                            <?php foreach ($mtLegal as $it) : ?>
                                <li><a<?php echo $it['class'] !== '' ? ' class="' . esc_attr($it['class']) . '"' : ''; ?> href="<?php echo esc_url($it['url']); ?>"><?php echo esc_html($it['label']); ?></a></li>
                            <?php endforeach; ?>
                            <?php if (mt_opt('legal_consent_button')) : ?>
                                <li data-mt-consent-item hidden><button type="button" class="mt-linkbtn" data-mt-consent-open>Cookie-Einstellungen</button></li>
                            <?php endif; ?>
                        </ul>
                    <?php endif; ?>
                </nav>
            </details>
        </div>
        <div class="site-footer__bar">
            <p class="site-footer__copy">&copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?><?php if ($mtNote !== '') : ?> · <?php echo esc_html(sprintf(__('Preise %s', 'michathemev5'), $mtNote)); ?><?php endif; ?></p>
            <?php if ($mtPay) : ?>
                <ul class="mt-pay" aria-label="<?php esc_attr_e('Zahlungsarten', 'michathemev5'); ?>"><?php foreach ($mtPay as $p) : ?><li><?php echo esc_html($p); ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
        </div>
        <?php mt_mode_toggle_row('footer'); ?>
        <?php mt_notification_center_render('footer'); ?>
    </div>
</footer>
<?php wp_footer(); ?>
<?php foreach (['floating-top-left', 'floating-top-right', 'floating-bottom-left', 'floating-bottom-right'] as $placement) { mt_notification_center_render($placement); } ?>
</body>
</html>
