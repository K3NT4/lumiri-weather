<?php
/**
 * tests/noaa_test.php
 *
 * NOAA tide predictions: request parameters (including the datum NOAA now
 * requires) and parsing of high/low events. Network-free: HTTP is stubbed.
 *
 * Usage: php tests/noaa_test.php
 */

define('ABSPATH', dirname(__DIR__) . '/');
define('SV_VADER_VER', '2.3.0');
define('DAY_IN_SECONDS', 86400);
define('MINUTE_IN_SECONDS', 60);

$GLOBALS['svv_requests'] = [];
function __($t, $d = null) { return $t; }
function is_wp_error($x) { return false; }
function add_query_arg($args, $url) { return $url . '?' . http_build_query($args); }
function wp_remote_retrieve_response_code($r) { return $r['code']; }
function wp_remote_retrieve_body($r) { return $r['body']; }
// Stub the plugin's HTTP helper before providers.php defines it.
function sv_vader_http_get($url, $args = []) {
	$GLOBALS['svv_requests'][] = $url;
	if (strpos($url, '/mdapi/') !== false) {
		return ['code' => 200, 'body' => json_encode(['stations' => [
			['id' => '1611400', 'name' => 'Nawiliwili', 'lat' => 21.9544, 'lng' => -159.3561],
			['id' => '9447130', 'name' => 'Seattle', 'lat' => 47.60264, 'lng' => -122.3393],
		]])];
	}
	parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
	if (($q['datum'] ?? '') === '') {
		// What the live API answers without a datum.
		return ['code' => 400, 'body' => '{"error":{"message":"Wrong Datum: Datum cannot be null or empty"}}'];
	}
	return ['code' => 200, 'body' => json_encode(['predictions' => [
		['t' => '2026-12-06 04:47', 'v' => '-0.194', 'type' => 'L'],
		['t' => '2026-12-06 12:26', 'v' => '3.324', 'type' => 'H'],
	]])];
}

require_once ABSPATH . 'includes/providers.php';

function svv_noaa_check($condition, $message) {
	if (!$condition) {
		fwrite(STDERR, "FAIL: " . $message . "\n");
		exit(1);
	}
	echo "PASS: " . $message . "\n";
}

function get_transient($key) { return $GLOBALS[$key] ?? false; }
function set_transient($key, $stations, $ttl) {
    svv_noaa_check($ttl === 604800 && count($stations[0]) === 3, 'Compact weekly station cache');
    $GLOBALS[$key] = $stations;
}
$res = sv_vader_tide_noaa(47.6062, -122.3321); // Seattle
svv_noaa_check(strpos($svv_requests[0], '?type=tidepredictions') !== false, 'Prediction stations only');
svv_noaa_check(sv_vader_tide_noaa(59.33, 18.06) === null && count($svv_requests) === 2, 'No remote station or extra request for Stockholm');
$pred = end($GLOBALS['svv_requests']);
parse_str((string) parse_url($pred, PHP_URL_QUERY), $q);

svv_noaa_check(strpos($pred, 'api.tidesandcurrents.noaa.gov/api/prod/datagetter') !== false, 'predictions use the NOAA CO-OPS datagetter');
svv_noaa_check(($q['datum'] ?? '') === 'MLLW', 'predictions request sends the required datum (MLLW)');
svv_noaa_check(($q['station'] ?? '') === '9447130', 'nearest station is chosen (Seattle, not the first in the list)');
svv_noaa_check(($q['interval'] ?? '') === 'hilo' && ($q['product'] ?? '') === 'predictions' && ($q['units'] ?? '') === 'metric', 'high/low predictions in metric units');
svv_noaa_check(($q['application'] ?? '') === 'lumiri-weather', 'application identifier is lumiri-weather');
svv_noaa_check(is_array($res) && count($res['events'] ?? []) === 2, 'two tide events are parsed');
svv_noaa_check($res['events'][0]['type'] === 'low' && $res['events'][1]['type'] === 'high', 'event types map L/H to low/high');
svv_noaa_check(abs($res['events'][1]['height'] - 3.324) < 0.0001, 'event height is parsed');
svv_noaa_check($res['events'][0]['time'] === '2026-12-06T04:47:00+00:00', 'event time is ISO 8601 in GMT');
svv_noaa_check(sv_vader_tide_noaa(0, 0) === null, 'missing coordinates return null');

echo "NOAA tide checks passed.\n";
