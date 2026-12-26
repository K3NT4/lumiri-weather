<?php
define('ABSPATH', __DIR__);
function check($ok, $message) {
    if (!$ok) throw new RuntimeException($message);
}
function __($s) { return $s; }
function sv_vader_get_options() { return $GLOBALS['options']; }
require __DIR__.'/../includes/format.php';
require __DIR__.'/../admin/page-alerts.php';
$options = ['units'=>'imperial','alert_cold_extreme'=>-20,'alert_precip_heavy'=>5,'alert_wind_strong'=>12.345];
check(count(sv_vader_get_alerts(['precip'=>6])) === 1, 'Metric rain comparison');
$display = sv_vader_alert_fields($options);
check($display['alert_precip_heavy'] === '0.20', 'Two decimal inches');
check(sv_vader_alert_fields($options, $display) === $options, 'Unchanged values retain precision');
$options = sv_vader_alert_fields($options, ['alert_cold_extreme'=>'5']);
check($options['alert_cold_extreme'] == -15 && sv_vader_get_alerts(['temp'=>-16])[0]['level'] === 'danger' && !sv_vader_get_alerts(['temp'=>0]), 'Fahrenheit limits');

require __DIR__.'/../includes/class-renderer.php';
function get_option($key) { return $key === 'time_format' ? 'H:i' : 'Y-m-d'; }
function wp_date($format, $time) {
    return (new DateTimeImmutable('@'.$time))->setTimezone(new DateTimeZone('Europe/Stockholm'))->format($format);
}
$events = array_fill(0, 6, ['time'=>'2026-12-25T12:00Z']);
$now = strtotime('2026-12-26T11:00Z');
check(!SV_Vader_Renderer::upcoming_tides($events, $now), 'No past tides');
$events[] = ['time'=>'2026-12-26T12:00Z'];
check(SV_Vader_Renderer::upcoming_tides($events, $now)[0]['label'] === '13:00 2026-12-26', 'Local tide after six past events');

define('MINUTE_IN_SECONDS', 60);
function sv_vader_stats_hit() {}
function sv_vader_stats_miss() {}
function sv_vader_api_lang() { return 'en'; }
function determine_locale() { return 'en_US'; }
function sv_vader_cache_get($key) {
    global $cache, $clock;
    return ($cache[$key][1] ?? 0) > $clock ? $cache[$key][0] : false;
}
function sv_vader_cache_set($key, $value, $ttl) {
    $GLOBALS['cache'][$key] = [$value, $GLOBALS['clock'] + $ttl];
}
function sv_vader_fetch_tides() { ++$GLOBALS['calls']; return null; }
function sv_vader_openmeteo_daily() { ++$GLOBALS['calls']; return []; }
function sv_vader_openmeteo_hourly() { ++$GLOBALS['calls']; return []; }
function sv_vader_openmeteo_current() { ++$GLOBALS['calls']; return ['_status'=>'request_failed']; }
require __DIR__.'/../includes/class-sv-vader.php';
$api = new SV_Vader_API(60);
$calls = 0;
foreach ([0, 1, 119, 120] as $clock) {
    check($api->get_tides('',1,2) === null, 'Failed tides stay null');
    $api->get_daily_forecast('',1,2);
    $api->get_hourly_forecast('',1,2);
    $api->get_provider_details('',1,2,['openmeteo']);
    check($calls === ($clock === 120 ? 8 : 4), 'Retry failures after two minutes');
}
$options['tide_provider'] = 'noaa';
$api->get_tides('',1,2);
$options['tide_custom_endpoint'] = 'https://example.test/secret';
$api->get_tides('',1,2);
check($calls === 10 && strpos(implode(array_keys($cache)), 'secret') === false, 'Hashed tide settings');

function add_query_arg($args, $url) { return $url; }
function sv_vader_http_get($url) { return $GLOBALS['xml']; }
function is_wp_error($r) { return false; }
function wp_remote_retrieve_response_code($r) { return 200; }
function wp_remote_retrieve_body($r) { return $r; }
// Reduced FMI timevaluepair observations with relative timestamps.
function observation($id, $pos, $param, $values) {
    $points = '';
    foreach ($values as $age => $value) {
        $date = gmdate('c', time() - $age);
        $points .= "<wml2:point><wml2:MeasurementTVP><wml2:time>$date</wml2:time><wml2:value>$value</wml2:value></wml2:MeasurementTVP></wml2:point>";
    }
    return "<obs><om:featureOfInterest><gml:identifier>$id</gml:identifier><gml:pos>$pos</gml:pos></om:featureOfInterest><om:result><wml2:MeasurementTimeseries gml:id='obs-1-$param'>$points</wml2:MeasurementTimeseries></om:result></obs>";
}
$near = observation('Kaisaniemi','60.17523 24.94459','t2m',[600=>5.3,1200=>4])
      . observation('Kaisaniemi','60.17523 24.94459','r_1h',[3600=>1,60=>'NaN'])
      . observation('Kaisaniemi','60.17523 24.94459','ws_10min',[7300=>5]);
$far = observation('Kumpula','60.20307 24.96131','t2m',[60=>8])
     . observation('Kumpula','60.20307 24.96131','ws_10min',[60=>7]);
foreach ([$near.$far,$far.$near] as $body) {
    $xml = '<root xmlns:om="http://www.opengis.net/om/2.0" xmlns:gml="http://www.opengis.net/gml/3.2" xmlns:wml2="http://www.opengis.net/waterml/2.0">'.$body.'</root>';
    $fmi = sv_vader_fmi_current(60.175,24.944);
    check($fmi['temp'] === 5.3 && $fmi['precip'] === 1.0 && $fmi['wind'] === null, 'Nearest station and latest fresh numeric values only');
}

$settings = file_get_contents(__DIR__.'/../admin/page-settings.php');
$admin = file_get_contents(__DIR__.'/../admin/admin.php');
check(preg_match('/^\t\tif .*svv_reset/m', $settings) && strpos($settings, 'onsubmit="return confirm(') !== false && strpos($settings, 'deletes your API keys') !== false, 'Independent reset notice and confirmation');
check(strpos($admin, "['cache_salt'] = wp_generate_uuid4()") !== false, 'Reset rotates cache salt');

function sv_vader_user_agent() { return 'Test'; }
function current_time() { return time(); }
$xml = json_encode(['properties'=>['timeseries'=>[['time'=>gmdate('c'),'data'=>['next_1_hours'=>['summary'=>['symbol_code'=>'fog_day']]]]]]]);
check(sv_vader_yr_current(1,2)['code'] === 45, 'Yr symbol');
check(sv_vader_consensus([['temp'=>-1,'precip'=>2]])['code'] === 71, 'Snow below freezing');
check(sv_vader_consensus([['cloud'=>90]])['code'] === 3, 'Cloud fallback');
check(sv_vader_consensus([['temp'=>2],['temp'=>6]])['temp'] == 4, 'Even median');
check(sv_vader_consensus(array_map(fn($angle)=>['wind_dir'=>$angle], [340,350,0,10,20]))['wind_dir'] == 0, 'North across wraparound');
check(sv_vader_precip(1, 'in')[0] === 0.04, 'Inches retain hundredths');
function sv_vader_provider_lang() { return 'en'; }
$xml = json_encode(['main'=>['temp'=>0], 'rain'=>['1h'=>1], 'snow'=>['1h'=>2]]);
check(sv_vader_openweathermap_current(1,2,'en','key')['precip'] === 3.0, 'Rain plus snow');
$alerts_page = file_get_contents(__DIR__.'/../admin/page-alerts.php');
check(strpos($alerts_page, 'type="checkbox" name="show_alerts"') !== false && strpos($alerts_page, "isset(\$_POST['show_alerts'])") !== false, 'Alert visibility control saves unchecked state');
