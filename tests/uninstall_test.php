<?php
define('WP_UNINSTALL_PLUGIN', true);
$wpdb = new class {
    public $options = 'options';
    function esc_like($s) { return $s; }
    function prepare($sql, $like) { return $like; }
    function get_col($sql) { return $sql === 'sv_vader_%' ? ['sv_vader_thanks_2026_dismissed'] : []; }
};
function is_multisite() { return true; }
function get_sites($args) { return array_slice(range(1,101), $args['offset'], $args['number']); }
function switch_to_blog($id) { $GLOBALS['site'] = $id; }
function restore_current_blog() { ++$GLOBALS['restored']; }
function delete_option($key) { $GLOBALS['removed'][$key][] = $GLOBALS['site']; }
function delete_site_option($key) {}
function delete_transient($key) {}
function delete_site_transient($key) {}
$restored = 0;
require __DIR__.'/../uninstall.php';
foreach (['sv_vader_options','sv_vader_thanks_2026_dismissed'] as $key) {
    if ($removed[$key] !== range(1,101) || $restored !== 101) throw new RuntimeException('Incomplete network cleanup');
}
