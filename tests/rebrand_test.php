<?php
/**
 * tests/rebrand_test.php
 *
 * Lumiri Weather (formerly Spelhubben Weather) rename guard. Locks every
 * technical identifier that existing installations, saved content,
 * translations and WordPress.org updates depend on, and checks the new
 * public name and aliases. No WordPress install or network access needed.
 *
 * Usage: php tests/rebrand_test.php
 */

define('ABSPATH', dirname(__DIR__) . '/');
define('SV_VADER_VER', '9.9.9');

$GLOBALS['svv_shortcodes'] = [];
function __($text, $domain = null) { return $text; }
function add_shortcode($tag, $callback) { $GLOBALS['svv_shortcodes'][$tag] = $callback; }

function svv_rebrand_check($condition, $message) {
	if (!$condition) {
		fwrite(STDERR, "FAIL: " . $message . "\n");
		exit(1);
	}
	echo "PASS: " . $message . "\n";
}

$root = dirname(__DIR__);
$read = function ($rel) use ($root) {
	$path = $root . '/' . $rel;
	svv_rebrand_check(is_readable($path), "file exists: $rel");
	return (string) file_get_contents($path);
};

// ── Plugin identity: slug, main file, text domain.
$main = $read('spelhubben-weather.php');
svv_rebrand_check(preg_match('/^ \* Plugin Name: Lumiri Weather$/m', $main) === 1, 'plugin header shows the new name');
svv_rebrand_check(preg_match('/^ \* Author: Lumiri$/m', $main) === 1, 'plugin header author is Lumiri');
svv_rebrand_check(preg_match('/^ \* Text Domain: spelhubben-weather$/m', $main) === 1, 'text domain stays spelhubben-weather');
svv_rebrand_check(preg_match('/^ \* Domain Path: \/languages$/m', $main) === 1, 'domain path unchanged');
svv_rebrand_check(strpos($main, "load_plugin_textdomain(\n\t\t\t'spelhubben-weather'") !== false, 'runtime loads the spelhubben-weather text domain');
svv_rebrand_check(strpos($main, 'Copyright (C) 2026 Spelhubben') !== false, 'copyright notice is unchanged by the rename');

$constants = $read('includes/constants.php');
svv_rebrand_check(strpos($constants, "define( 'SV_VADER_SLUG', 'spelhubben-weather' )") !== false, 'SV_VADER_SLUG is spelhubben-weather');
svv_rebrand_check(strpos($constants, "define( 'SV_VADER_PLUGIN_NAME', 'Lumiri Weather' )") !== false, 'SV_VADER_PLUGIN_NAME is Lumiri Weather');
svv_rebrand_check(strpos($constants, "define( 'SV_VADER_PLUGIN_FORMER_NAME', 'Spelhubben Weather' )") !== false, 'former name constant is Spelhubben Weather');
svv_rebrand_check(strpos($constants, "define( 'SV_VADER_TAGLINE', 'Multiple sources. One weather experience.' )") !== false, 'tagline constant matches the official slogan');

$readme = $read('readme.txt');
svv_rebrand_check(strpos($readme, "=== Lumiri Weather ===") === 0, 'readme.txt title is Lumiri Weather');
svv_rebrand_check(preg_match('/^Contributors: spelhubben$/m', $readme) === 1, 'readme.txt keeps the WordPress.org contributor account');
svv_rebrand_check(preg_match('/^Stable tag: (\S+)$/m', $readme, $m) === 1 && preg_match('/^ \* Version: (\S+)$/m', $main, $v) === 1 && $m[1] === $v[1], 'readme Stable tag equals plugin Version');
svv_rebrand_check(preg_match("/define\\( 'SV_VADER_VER', '([^']+)' \\)/", $main, $c) === 1 && $c[1] === $v[1], 'SV_VADER_VER equals plugin Version');
svv_rebrand_check((require __DIR__ . '/../blocks/spelhubben-weather/index.asset.php')['version'] === $c[1], 'Block asset matches SV_VADER_VER');
// WordPress.org pairs caption N with .wordpress-org/screenshot-N.*
preg_match('/== Screenshots ==\n(.*?)\n== /s', $readme, $sc);
$captions = preg_match_all('/^(\d+)\. \S/m', $sc[1] ?? '', $cm) ? array_map('intval', $cm[1]) : [];
$shots = array_map(function ($f) { return (int) preg_replace('/\D/', '', basename($f)); }, glob("$root/.wordpress-org/screenshot-*.{png,jpg}", GLOB_BRACE));
sort($shots);
svv_rebrand_check($captions !== [] && $captions === range(1, count($captions)) && $captions === $shots, 'readme screenshot captions match .wordpress-org/screenshot-N files');

// ── Gutenberg block: name, folder and translation hash.
$block = json_decode($read('blocks/spelhubben-weather/block.json'), true);
svv_rebrand_check(($block['name'] ?? '') === 'spelhubben-weather/spelhubben-weather', 'block name unchanged (stored in post content)');
svv_rebrand_check(($block['textdomain'] ?? '') === 'spelhubben-weather', 'block text domain unchanged');
svv_rebrand_check(($block['title'] ?? '') === 'Lumiri Weather', 'block title is Lumiri Weather');
svv_rebrand_check(in_array('spelhubben', $block['keywords'] ?? [], true) && in_array('lumiri', $block['keywords'] ?? [], true), 'block can be found by the old and new name');
$hash = md5('blocks/spelhubben-weather/index.js');
foreach (['sv_SE', 'nb_NO'] as $locale) {
	svv_rebrand_check(is_readable("$root/languages/spelhubben-weather-$locale-$hash.json"), "block script translations for $locale match the block path hash");
	foreach (['po', 'mo', 'l10n.php'] as $ext) {
		svv_rebrand_check(is_readable("$root/languages/spelhubben-weather-$locale.$ext"), "translation file spelhubben-weather-$locale.$ext exists");
	}
}
svv_rebrand_check(is_readable("$root/languages/spelhubben-weather.pot"), 'translation template keeps the text domain file name');
$block_php = $read('includes/class-block.php');
svv_rebrand_check(strpos($block_php, "'sv/vader'") !== false, 'legacy sv/vader block still registered');
svv_rebrand_check(strpos($block_php, "register_block_pattern_category( 'spelhubben-weather'") !== false, 'pattern category name unchanged');
svv_rebrand_check(strpos($block_php, "'spelhubben-weather/weather-card'") !== false, 'pattern names unchanged');
svv_rebrand_check(strpos($block_php, "'spelhubben-weather-spelhubben-weather-editor-script'") !== false, 'block editor script handle unchanged');

// ── Shortcodes.
require_once $root . '/includes/brand.php';
$tags = sv_vader_shortcode_tags();
svv_rebrand_check(($tags[0] ?? '') === 'spelhubben_weather', 'canonical shortcode stays [spelhubben_weather]');
svv_rebrand_check(in_array('lumiri_weather', $tags, true), '[lumiri_weather] alias is available');
require_once $root . '/includes/class-plugin.php';
$plugin = (new ReflectionClass('SV_Vader_Plugin'))->newInstanceWithoutConstructor();
$plugin->register_shortcodes();
svv_rebrand_check(isset($GLOBALS['svv_shortcodes']['spelhubben_weather']), '[spelhubben_weather] is registered');
svv_rebrand_check(isset($GLOBALS['svv_shortcodes']['lumiri_weather']), '[lumiri_weather] is registered');
svv_rebrand_check($GLOBALS['svv_shortcodes']['spelhubben_weather'] == $GLOBALS['svv_shortcodes']['lumiri_weather'], 'both shortcodes use the same handler');
$assets = $read('includes/class-assets.php');
svv_rebrand_check(strpos($assets, 'sv_vader_shortcode_tags()') !== false, 'asset loader detects every shortcode tag');
$admin = $read('admin/admin.php');
svv_rebrand_check(strpos($admin, '(spelhubben_weather|lumiri_weather)') !== false, 'admin preview accepts both shortcode tags');
svv_rebrand_check(strpos($read('includes/integrations/vc.php'), "'base' => 'spelhubben_weather'") !== false, 'WPBakery element base unchanged');

// ── Style preset key and alias.
require_once $root . '/includes/presets.php';
svv_rebrand_check(array_key_exists('spelhubben', sv_vader_style_presets()), 'style preset key spelhubben unchanged');
svv_rebrand_check(!array_key_exists('lumiri', sv_vader_style_presets()), 'lumiri is an alias, not a second preset');
svv_rebrand_check(sv_vader_normalize_style_preset('lumiri') === 'spelhubben', 'style_preset="lumiri" selects the brand style');
svv_rebrand_check(sv_vader_normalize_style_preset(' Lumiri ') === 'spelhubben', 'lumiri alias is trimmed and case-insensitive');
svv_rebrand_check(sv_vader_normalize_style_preset('spelhubben') === 'spelhubben', 'stored style_preset="spelhubben" still works');
svv_rebrand_check(strpos($read('assets/style.css'), '.sv-vader.svv-style-spelhubben') !== false, 'brand style CSS class unchanged');

// ── Stored data, admin screens, widget, hooks.
$options = $read('includes/options.php');
svv_rebrand_check(strpos($options, "'sv_vader_options'") !== false, 'settings option name unchanged');
svv_rebrand_check(strpos($admin, "register_setting( 'sv_vader_group', 'sv_vader_options'") !== false, 'settings group unchanged');
foreach (['sv-vader', 'sv-vader-alerts', 'sv-vader-shortcodes', 'sv-vader-performance'] as $slug) {
	svv_rebrand_check(strpos($admin, "'" . $slug . "'") !== false, "admin page slug $slug unchanged");
}
foreach (['svv_check_attrib', 'svv_preview_shortcode', 'svv_load_wporg_showcase'] as $ajax) {
	svv_rebrand_check(strpos($admin, 'wp_ajax_' . $ajax) !== false, "AJAX action $ajax unchanged");
}
svv_rebrand_check(strpos($read('includes/Widget/class-widget.php'), "'sv_vader_widget',") !== false, 'widget id unchanged');
svv_rebrand_check(strpos($read('includes/class-renderer.php'), "'sv-vader spelhubben-weather '") !== false, 'front-end wrapper classes unchanged');
$all_php = '';
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/includes')) as $f) {
	if ($f->isFile() && substr($f->getFilename(), -4) === '.php') $all_php .= file_get_contents($f->getPathname());
}
foreach (["do_action('sv_vader_render_assets'", "apply_filters('sv_vader_api_lang'", "apply_filters('sv_vader_hour_time_format'", "apply_filters('sv_vader_wmo_text'"] as $hook) {
	svv_rebrand_check(strpos($all_php, $hook) !== false, "public hook unchanged: $hook");
}
svv_rebrand_check(strpos($all_php, "'spelhubben_plugins_list_v2'") !== false, 'showcase transient key unchanged');
svv_rebrand_check(strpos($all_php, "\$user = 'spelhubben';") !== false, 'showcase still queries the spelhubben WordPress.org account');
svv_rebrand_check(sv_vader_wporg_slug() === 'spelhubben-weather', 'stable WordPress.org slug helper');
svv_rebrand_check(strpos($all_php, 'return sv_vader_wporg_slug();') !== false, 'showcase excludes itself by slug, not by folder name');

$uninstall = $read('uninstall.php');
foreach (["'sv_vader_options'", "'spelhubben_weather_options'", "'widget_sv_vader_widget'", "'spelhubben_weather_'", "'_transient_spelhubben_'", "'_site_transient_spelhubben_'"] as $key) {
	svv_rebrand_check(strpos($uninstall, $key) !== false, "uninstall still removes $key");
}

// ── Outbound identification.
$ua = sv_vader_user_agent();
svv_rebrand_check($ua === 'Lumiri-Weather/9.9.9 (+https://wordpress.org/plugins/spelhubben-weather/)', 'User-Agent names the product, version and plugin page');
svv_rebrand_check(sv_vader_user_agent('ops@example.test') === $ua . ' (ops@example.test)', 'User-Agent appends contact details for MET Norway');
svv_rebrand_check(strpos($all_php, 'Spelhubben-Weather/') === false, 'no hard-coded old User-Agent left');

// ── Release pipeline targets the existing WordPress.org slug only.
$deploy = $read('.github/workflows/deploy-wporg.yml');
$assets_wf = $read('.github/workflows/wporg-assets.yml');
svv_rebrand_check(strpos($deploy, 'SLUG: spelhubben-weather') !== false, 'release deploy targets slug spelhubben-weather');
svv_rebrand_check(strpos($assets_wf, 'spelhubben-weather/spelhubben-weather.php') !== false, 'asset check queries the existing plugin');
svv_rebrand_check(strpos($assets_wf, 'environment:') === false && strpos($assets_wf, 'SVN_PASSWORD') === false && strpos($assets_wf, 'action-wordpress-plugin-asset-update') === false, 'asset check has no publication path or credentials');
foreach ([$deploy, $assets_wf] as $workflow) {
	svv_rebrand_check(strpos($workflow, 'workflow_dispatch:') !== false && preg_match('/^\s*push:/m', $workflow) !== 1, 'WordPress.org workflow must be started manually');
	svv_rebrand_check(strpos($workflow, "github.ref == 'refs/heads/main'") !== false, 'WordPress.org workflow only runs from main');
}
svv_rebrand_check(strpos($deploy, 'check-wporg-release-tag.sh') !== false && strpos($deploy, 'quality.yml/runs') !== false && strpos($deploy, 'needs: preflight') !== false && strpos($deploy, 'environment: wordpress-org') !== false, 'release deploy requires tag and CI checks before environment approval');

echo "Rebrand compatibility checks passed.\n";
