<?php

declare(strict_types=1);

namespace Mgd\MichaThemeV5\Kit\Platform\WordPress;

// Knopf "Aktualisieren" in Weitere Plugins (Kit 1.18, A19): Angebot frisch holen, dann normaler WP-Updater
// (unser Download-Filter prüft Größe + SHA-256, Einstellungen + Aktiv-Zustand bleiben). Nur update_plugins, Nonce je Datei, nur MGD-Plugins
final class UpdateNow
{
    public const ACTION = 'mgd_tools_update';

    public static function nonceAction(string $file): string
    {
        return self::ACTION . '_' . $file;
    }

    public static function url(string $file, \Closure $nonce): string
    {
        return 'admin-post.php?' . http_build_query(['action' => self::ACTION, 'plugin' => $file, '_wpnonce' => (string) $nonce(self::nonceAction($file))]);
    }

    public static function handle(string $owner): void
    {
        $file = is_string($_GET['plugin'] ?? null) ? (string) $_GET['plugin'] : '';
        try {
            $ok = \current_user_can('update_plugins')
                && \wp_verify_nonce((string) ($_GET['_wpnonce'] ?? ''), self::nonceAction($file)) !== false
                && PluginToggle::allowed($file, PluginToggle::known($owner), CatalogState::wpPlugins());
            if (!$ok) {
                \wp_safe_redirect(\admin_url('admin.php?page=' . Tools::PAGE_CATALOG));
                exit;
            }
            // Kit-Update-Caches + WP-Angebot verwerfen, neu fragen
            global $wpdb;
            if (isset($wpdb) && is_object($wpdb)) {
                foreach ((array) $wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE '\\_site\\_transient\\_mgd\\_kit\\_upd\\_%'") as $o) {
                    \delete_site_transient(substr((string) $o, strlen('_site_transient_')));
                }
            }
            // gezielt je Produkt (auch Multisite/Objekt-Cache, Befund Prüfung)
            foreach (Tools::entries() as $e) {
                \delete_site_transient('mgd_kit_upd_' . str_replace('-', '_', (string) $e['product']));
            }
            \delete_site_transient('update_plugins');
            if (function_exists('wp_update_plugins')) {
                \wp_update_plugins();
            }
            \wp_safe_redirect(\admin_url('update.php?' . http_build_query(['action' => 'upgrade-plugin', 'plugin' => $file, '_wpnonce' => \wp_create_nonce('upgrade-plugin_' . $file)])));
            exit;
        } catch (\Throwable) {
            \wp_safe_redirect(\admin_url('admin.php?page=' . Tools::PAGE_CATALOG));
            exit;
        }
    }
}
