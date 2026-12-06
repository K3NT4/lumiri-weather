<?php
/**
 * tests/settings_export_test.php
 *
 * Settings export/import: sensitive values, older export files, cache salt,
 * input validation, admin handler guards and error notices. No WordPress
 * install or network access needed.
 *
 * Usage: php tests/settings_export_test.php
 */

define('ABSPATH', dirname(__DIR__) . '/');
define('SV_VADER_VER', '2.3.0');

$GLOBALS['svv_options'] = [];
$GLOBALS['svv_filters'] = [];
function __($t, $d = null) { return $t; }
function get_option($k, $def = false) { return $GLOBALS['svv_options'][$k] ?? $def; }
function wp_parse_args($a, $d = []) { return array_merge($d, is_array($a) ? $a : []); }
function sanitize_text_field($v) { return is_scalar($v) ? trim(strip_tags((string) $v)) : ''; }
function esc_url_raw($u, $p = null) { return filter_var((string) $u, FILTER_VALIDATE_URL) ? (string) $u : ''; }
function wp_parse_url($u, $c = -1) { return parse_url($u, $c); }
function apply_filters($h, $v) { return isset($GLOBALS['svv_filters'][$h]) ? $GLOBALS['svv_filters'][$h]($v) : $v; }

require_once ABSPATH . 'includes/options.php';

function svv_exp_check($condition, $message) {
	if (!$condition) {
		fwrite(STDERR, "FAIL: " . $message . "\n");
		exit(1);
	}
	echo "PASS: " . $message . "\n";
}

/** Simulate the import pipeline: prepare + sanitize, as the admin handler does. */
function svv_import($data) {
	$prepared = sv_vader_prepare_settings_import($data, sv_vader_get_options());
	return $prepared === null ? null : sv_vader_sanitize_options($prepared);
}

$secrets = [
	'owm_api_key'          => 'OWM-SECRET-123',
	'weatherapi_api_key'   => 'WAPI-SECRET-456',
	'tide_api_key'         => 'TIDE-SECRET-789',
	'tide_custom_endpoint' => 'https://tides.example.test/api?token=TOKEN-SECRET',
	'yr_contact'           => 'owner@example.test',
];
$site = array_merge(sv_vader_default_options(), $secrets, [
	'default_ort'   => 'Lund',
	'cache_minutes' => 25,
	'cache_salt'    => 'SITE-SALT',
	'prov_openweathermap' => 1,
]);
$GLOBALS['svv_options']['sv_vader_options'] = $site;

// ── Sensitive key list.
$sensitive = sv_vader_sensitive_option_keys();
foreach (array_keys($secrets) as $key) {
	svv_exp_check(in_array($key, $sensitive, true), "$key is treated as sensitive");
}
svv_exp_check(!in_array('cache_salt', $sensitive, true), 'cache_salt is handled separately (never exported, never imported)');

// ── Export without opt-in.
$export = sv_vader_build_settings_export(sv_vader_get_options());
$json   = json_encode($export);
foreach ($secrets as $key => $value) {
	svv_exp_check(!array_key_exists($key, $export), "default export omits $key");
	svv_exp_check(strpos($json, $value) === false, "default export does not contain the value of $key anywhere");
}
svv_exp_check(!array_key_exists('cache_salt', $export) && strpos($json, 'SITE-SALT') === false, 'default export omits cache_salt');
svv_exp_check($export['default_ort'] === 'Lund' && $export['cache_minutes'] === 25 && $export['prov_openweathermap'] === 1, 'default export keeps ordinary settings');
svv_exp_check(($export['_export']['format'] ?? null) === 2 && ($export['_export']['sensitive'] ?? '') === 'omitted', 'export metadata states that sensitive values were omitted');
svv_exp_check(($export['_export']['plugin'] ?? '') === 'spelhubben-weather', 'export metadata names the stable plugin slug');
svv_exp_check(count(array_diff(array_merge(array_keys($secrets), ['cache_salt']), $export['_export']['omitted'])) === 0, 'export metadata lists every omitted key');

// ── Export with opt-in.
$full = sv_vader_build_settings_export(sv_vader_get_options(), true);
foreach ($secrets as $key => $value) {
	svv_exp_check(($full[$key] ?? null) === $value, "opt-in export includes $key");
}
svv_exp_check(!array_key_exists('cache_salt', $full), 'opt-in export still omits cache_salt');
svv_exp_check($full['_export']['sensitive'] === 'included' && $full['_export']['omitted'] === ['cache_salt'], 'opt-in export metadata states that sensitive values are included');

// ── Filter can add a sensitive key (e.g. an add-on secret).
$GLOBALS['svv_filters']['sv_vader_sensitive_option_keys'] = function ($keys) { $keys[] = 'default_ort'; return $keys; };
svv_exp_check(!array_key_exists('default_ort', sv_vader_build_settings_export(sv_vader_get_options())), 'sv_vader_sensitive_option_keys filter extends the omitted keys');
unset($GLOBALS['svv_filters']['sv_vader_sensitive_option_keys']);

// ── Import a new-format file (no secrets) on a site with secrets: keep them.
$file = json_decode(json_encode(array_merge($export, ['default_ort' => 'Umeå', 'cache_minutes' => 40])), true);
$after = svv_import($file);
svv_exp_check($after !== null, 'new-format export imports');
foreach ($secrets as $key => $value) {
	svv_exp_check($after[$key] === $value, "import of a file without $key keeps the saved value");
}
svv_exp_check($after['default_ort'] === 'Umeå' && $after['cache_minutes'] === 40, 'import applies ordinary settings from the file');
svv_exp_check($after['cache_salt'] === 'SITE-SALT', 'import keeps the site cache_salt');
svv_exp_check(!array_key_exists('_export', $after), 'export metadata is not stored as an option');

// ── Import an older (2.2.5-style) full export: flat object with keys and salt.
$old = array_merge(sv_vader_default_options(), [
	'default_ort' => 'Malmö', 'owm_api_key' => 'OLD-OWM', 'weatherapi_api_key' => 'OLD-WAPI',
	'tide_api_key' => 'OLD-TIDE', 'yr_contact' => 'old@example.test', 'cache_salt' => 'FOREIGN-SALT',
	'prov_openweathermap' => 1,
]);
$after = svv_import(json_decode(json_encode($old), true));
svv_exp_check($after !== null, 'older full export (no metadata) still imports');
svv_exp_check($after['owm_api_key'] === 'OLD-OWM' && $after['weatherapi_api_key'] === 'OLD-WAPI' && $after['tide_api_key'] === 'OLD-TIDE', 'older full export restores its API keys');
svv_exp_check($after['yr_contact'] === 'old@example.test' && $after['default_ort'] === 'Malmö', 'older full export restores contact and ordinary settings');
svv_exp_check($after['cache_salt'] === 'SITE-SALT', 'cache_salt from an older export is never imported');

// ── Deliberate deletion of a saved key.
$clear = $old; $clear['owm_api_key'] = ''; $clear['tide_api_key'] = '';
$after = svv_import($clear);
svv_exp_check($after['owm_api_key'] === '' && $after['tide_api_key'] === '', 'a file with an explicitly empty key clears the saved key');
$form = array_merge($site, ['owm_api_key' => '', 'weatherapi_api_key' => '']);
$saved = sv_vader_sanitize_options($form);
svv_exp_check($saved['owm_api_key'] === '' && $saved['weatherapi_api_key'] === '', 'settings form with emptied key fields still deletes the saved keys');
svv_exp_check($saved['cache_salt'] === 'SITE-SALT', 'settings form keeps the cache salt');

// ── Validation of imported values.
svv_exp_check(svv_import(null) === null && svv_import('x') === null && svv_import([]) === null, 'non-object JSON is rejected');
svv_exp_check(svv_import(['a', 'b']) === null, 'a JSON list is rejected');
svv_exp_check(svv_import(['unrelated' => 1, '_export' => ['format' => 2]]) === null, 'a file without any known setting is rejected');
$hostile = ['default_ort' => ['nested' => 'x'], 'owm_api_key' => ['x'], 'cache_minutes' => '15', 'map_engine' => 'evil', 'default_layout' => '<script>', 'tide_custom_endpoint' => 'http://insecure.example.test/'];
$after = svv_import($hostile);
svv_exp_check($after !== null, 'a file with some valid settings imports');
svv_exp_check($after['default_ort'] === 'Stockholm', 'non-scalar value is dropped and the default applies');
svv_exp_check($after['owm_api_key'] === 'OWM-SECRET-123', 'non-scalar secret is dropped and the saved key is kept');
svv_exp_check($after['cache_minutes'] === 15, 'numeric strings are sanitized to integers');
svv_exp_check($after['map_engine'] === 'auto' && $after['default_layout'] === 'card', 'values outside the allowed lists fall back to safe defaults');
svv_exp_check($after['tide_custom_endpoint'] === '', 'non-HTTPS tide endpoint is rejected');
svv_exp_check(!array_key_exists('nested', $after) && !array_key_exists('unrelated', (array) svv_import(['default_ort' => 'Oslo', 'unrelated' => 1])), 'unknown keys are not stored');

// ── Admin handler guards and notices (source checks; the handlers call wp_die/exit).
$admin    = (string) file_get_contents(ABSPATH . 'admin/admin.php');
$settings = (string) file_get_contents(ABSPATH . 'admin/page-settings.php');
$export_fn = substr($admin, strpos($admin, 'function sv_vader_handle_export_settings'), 1600);
$import_fn = substr($admin, strpos($admin, 'function sv_vader_handle_import_settings'), 6000);
svv_exp_check(strpos($export_fn, "current_user_can( 'manage_options' )") < strpos($export_fn, 'check_admin_referer( \'svv_export_settings_action\', \'svv_export_settings_nonce\' )') && strpos($export_fn, "check_admin_referer") < strpos($export_fn, 'svv_export_include_sensitive'), 'export checks capability, then nonce, before reading the opt-in');
svv_exp_check(strpos($export_fn, 'sv_vader_build_settings_export( sv_vader_get_options(), $include_sensitive )') !== false, 'export handler uses the filtered export builder');
svv_exp_check(strpos($import_fn, "current_user_can( 'manage_options' )") !== false && strpos($import_fn, "check_admin_referer( 'svv_import_settings_action', 'svv_import_settings_nonce' )") !== false, 'import checks capability and nonce');
svv_exp_check(strpos($import_fn, 'sv_vader_prepare_settings_import( $data, sv_vader_get_options() )') < strpos($import_fn, 'sv_vader_sanitize_options( $prepared )'), 'import validates and merges before sanitizing');
svv_exp_check(strpos($import_fn, 'is_uploaded_file') !== false && strpos($import_fn, '262144') !== false, 'import keeps upload and size checks');
svv_exp_check(strpos($admin, 'svv_import_msg') === false && strpos($settings, 'svv_import_msg') === false, 'import notices no longer take free text from the URL');
svv_exp_check(strpos($settings, "sanitize_key( wp_unslash( \$_GET['svv_import_error'] ) )") !== false && strpos($settings, 'isset( $messages[ $code ] )') !== false, 'import notice maps a sanitized code to a fixed message');
svv_exp_check(preg_match('/name="svv_export_include_sensitive" value="1" autocomplete="off" \/>/', $settings) === 1 && strpos($settings, 'checked') === false, 'export opt-in is an unchecked box on every page load');

echo "Settings export checks passed.\n";
