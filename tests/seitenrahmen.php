<?php

declare(strict_types=1);

// Seitenrahmen: Kopf kommt vom Baukasten (frame), das Plugin liefert nur noch Reiter + Inhalt
define('ABSPATH', __DIR__ . '/');
function sanitize_key($k): string { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $k)); }
function wp_unslash($v) { return $v; }
function esc_html($s): string { return htmlspecialchars((string) $s, ENT_QUOTES); }
function esc_url($s): string { return htmlspecialchars((string) $s, ENT_QUOTES); }
function admin_url(string $p = ''): string { return 'https://shop.example.test/wp-admin/' . $p; }
function add_query_arg(array $a, string $u): string { return $a ? $u . '&' . http_build_query($a) : $u; }

$root = dirname(__DIR__) . '/plugin/michatheme-v5';
require $root . '/includes/class-mt-admin.php';

$fails = 0;
$ok = static function (string $n, bool $c) use (&$fails): void { echo ($c ? 'OK   ' : 'FEHL ') . $n . "\n"; $fails += $c ? 0 : 1; };

$_GET = ['mt_msg' => 'saved', 'n' => '2'];
$wrap = new ReflectionMethod(MT_Admin::class, 'wrap');
ob_start();
$wrap->invoke(null, 'license', '<p id="inhalt">Inhalt</p>');
$html = (string) ob_get_clean();

$ok('kein eigener Seitenkopf', !str_contains($html, '<header') && !str_contains($html, '<h1'));
$ok('kein eigenes div.wrap, kein eigenes wp-header-end', !str_contains($html, 'class="wrap') && !str_contains($html, 'wp-header-end'));
$ok('Reiter vor Meldung vor Inhalt', strpos($html, 'nav-tab-wrapper') < strpos($html, '2 Einstellungen gespeichert.') && strpos($html, '2 Einstellungen gespeichert.') < strpos($html, 'id="inhalt"'));
$ok('aktiver Reiter Lizenzen', preg_match('/nav-tab-active"[^>]*aria-current="page">Lizenzen</', $html) === 1);

$main = (string) file_get_contents($root . '/michatheme-v5.php');
$ok('Baukasten baut den Rahmen (frame + intro)', str_contains($main, "'frame' => true") && str_contains($main, "'intro' => 'Hier stellst du MichaThemeV5 ein.'"));
$ok('Baukasten kennt unseren Reiter Lizenzen (ownPro)', str_contains($main, "'ownPro' => true"));
exit($fails === 0 ? 0 : 1);
