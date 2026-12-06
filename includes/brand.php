<?php
/**
 * Brand helpers shared by the runtime (2.3.0+).
 *
 * The product is called Lumiri Weather (formerly Spelhubben Weather). The
 * technical identifiers below keep their pre-2.3.0 values for backward
 * compatibility and must not be renamed:
 * WordPress.org slug, plugin folder and main file "spelhubben-weather",
 * text domain "spelhubben-weather", block "spelhubben-weather/spelhubben-weather",
 * shortcode [spelhubben_weather], option "sv_vader_options".
 *
 * @package Spelhubben_Weather
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'sv_vader_shortcode_tags' ) ) {
	/**
	 * Registered shortcode tags. The first one is canonical and is what the
	 * admin builder generates; never remove it (it is stored in site content).
	 * [lumiri_weather] is an equivalent alias added in 2.3.0.
	 *
	 * @return string[]
	 */
	function sv_vader_shortcode_tags() {
		return array( 'spelhubben_weather', 'lumiri_weather' );
	}
}

if ( ! function_exists( 'sv_vader_wporg_slug' ) ) {
	/**
	 * The plugin's WordPress.org slug. Stable since the first release and
	 * independent of the folder the plugin is installed in or the product name.
	 *
	 * @return string
	 */
	function sv_vader_wporg_slug() {
		return defined( 'SV_VADER_SLUG' ) ? SV_VADER_SLUG : 'spelhubben-weather';
	}
}

if ( ! function_exists( 'sv_vader_user_agent' ) ) {
	/**
	 * Identifying User-Agent for outbound requests, e.g.
	 * "Lumiri-Weather/2.3.0 (+https://wordpress.org/plugins/spelhubben-weather/)".
	 * MET Norway requires an identifying User-Agent; site owners can append
	 * contact details in the settings.
	 *
	 * @param string $suffix Optional extra product comment, e.g. contact details.
	 * @return string
	 */
	function sv_vader_user_agent( $suffix = '' ) {
		$ver = defined( 'SV_VADER_VER' ) ? SV_VADER_VER : '2';
		$ua  = 'Lumiri-Weather/' . $ver . ' (+https://wordpress.org/plugins/spelhubben-weather/)';
		$suffix = trim( (string) $suffix );
		if ( $suffix !== '' ) {
			$ua .= ' (' . $suffix . ')';
		}
		return $ua;
	}
}
