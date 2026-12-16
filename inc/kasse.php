<?php
/**
 * Kasse 2.5.16 - Schrittleiste über Kasse und Bestätigung. Nur Aussehen:
 * Felder, Zahlarten, Häkchen und der Bestell-Button kommen weiter von WooCommerce.
 */
defined('ABSPATH') || exit;

// Schrittleiste Warenkorb > Kasse > Bestätigung, $aktiv = 2 oder 3
function mt_checkout_steps_html(int $aktiv): string
{
    if (!mt_opt('checkout_steps')) {
        return ''; // Schalter in MGD Tools aus
    }
    $schritte = [
        1 => [__('Warenkorb', 'michathemev5'), wc_get_cart_url()],
        2 => [__('Kasse', 'michathemev5'), ''],
        3 => [__('Bestätigung', 'michathemev5'), ''],
    ];
    // nur einmal pro Seite (Block und klassisch koennen beide feuern)
    static $schon = [];
    if (isset($schon[$aktiv])) {
        return '';
    }
    $schon[$aktiv] = true;
    $html = '<ol class="mt-kprog" aria-label="' . esc_attr__('Bestellschritte', 'michathemev5') . '">';
    foreach ($schritte as $nr => [$text, $url]) {
        $stand = $nr < $aktiv ? 'done' : ($nr === $aktiv ? 'now' : 'next');
        $inhalt = '<span class="mt-kprog__n" aria-hidden="true">' . $nr . '</span><span class="mt-kprog__t">' . esc_html($text) . '</span>';
        // fertiger Warenkorb-Schritt bleibt ein Link zurück
        if ($stand === 'done' && $url && $aktiv === 2) {
            $inhalt = '<a href="' . esc_url($url) . '">' . $inhalt . '</a>';
        }
        $html .= '<li class="mt-kprog__s is-' . $stand . '"' . ($stand === 'now' ? ' aria-current="step"' : '') . '>' . $inhalt . '</li>';
    }
    return $html . '</ol>';
}

// Block-Kasse (auf Bestellt-/Bezahlen-Seite rendert Woo hier die klassische Seite, dann nicht)
add_filter('render_block_woocommerce/checkout', static function ($html) {
    if (is_wc_endpoint_url('order-received') || is_wc_endpoint_url('order-pay')) {
        return $html;
    }
    return mt_checkout_steps_html(2) . $html;
});
// Klassische Kasse (Shortcode)
add_action('woocommerce_before_checkout_form', static function (): void {
    echo mt_checkout_steps_html(2); // phpcs:ignore WordPress.Security.EscapeOutput -- oben escaped
}, 1);
// Bestätigung: Block und klassisch
add_filter('render_block_woocommerce/order-confirmation-status', static fn ($html) => mt_checkout_steps_html(3) . $html);
add_action('woocommerce_before_thankyou', static function (): void {
    echo mt_checkout_steps_html(3); // phpcs:ignore WordPress.Security.EscapeOutput -- oben escaped
}, 1);
