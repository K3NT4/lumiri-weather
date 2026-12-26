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
