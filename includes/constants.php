<?php
/**
 * Plugin metadata and WordPress.org identity.
 *
 * @package Spelhubben_Weather
 * @since 1.8.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'SV_VADER_PLUGIN_NAME' ) ) {
	define( 'SV_VADER_PLUGIN_NAME', 'Lumiri Weather' );
}
// Name used before 2.3.0. Shown during the transition period only.
if ( ! defined( 'SV_VADER_PLUGIN_FORMER_NAME' ) ) {
	define( 'SV_VADER_PLUGIN_FORMER_NAME', 'Spelhubben Weather' );
}
if ( ! defined( 'SV_VADER_TAGLINE' ) ) {
	define( 'SV_VADER_TAGLINE', 'Multiple sources. One weather experience.' );
}
// Stable WordPress.org slug. Never rename: it identifies the plugin for updates,
// translations (text domain), the plugin folder and the main file.
if ( ! defined( 'SV_VADER_SLUG' ) ) {
	define( 'SV_VADER_SLUG', 'spelhubben-weather' );
}
