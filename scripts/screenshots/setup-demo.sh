#!/usr/bin/env bash
# Prepares a disposable WordPress test site for the Lumiri Weather screenshots.
#
# Usage: scripts/screenshots/setup-demo.sh <wp-cli command>
#   e.g. scripts/screenshots/setup-demo.sh "$HOME/Local Sites/lumiri-clean-install/lumiri-tools/wp"
#
# Only run this against a test site: it changes the site title, the admin
# display name, the plugin settings and the demo pages listed below.
# Running it again updates the same pages instead of creating new ones.
set -euo pipefail
WP="${1:?Give the wp-cli command for the test site}"
wp() { "$WP" "$@" 2> >(grep -v 'Deprecated' >&2); }

wp option update blogname 'Lumiri Weather Demo' >/dev/null
wp option update blogdescription 'Multiple sources. One weather experience.' >/dev/null
wp option update WPLANG '' >/dev/null # English (United States)
wp theme activate twentytwentyfive >/dev/null 2>&1 || true
wp user update 1 --display_name='Site Admin' >/dev/null
wp user meta delete 1 default_password_nag >/dev/null 2>&1 || true
wp option update timezone_string 'Europe/Stockholm' >/dev/null
wp option update date_format 'j F Y' >/dev/null

# Plugin settings: defaults plus a contact URL for MET Norway (MET Norway rejects
# example.com contacts with HTTP 403, so the public plugin page is used).
# No API keys: OpenWeatherMap and WeatherAPI.com stay off.
wp eval '
$o = sv_vader_get_options();
$o = array_merge($o, [
	"default_ort" => "Stockholm", "cache_minutes" => 15, "default_layout" => "card",
	"map_default" => 1, "map_engine" => "auto", "icon_style" => "modern-gradient",
	"prov_openmeteo" => 1, "prov_smhi" => 1, "prov_yr" => 1, "prov_metno_nowcast" => 1, "prov_fmi" => 1,
	"prov_openweathermap" => 0, "prov_weatherapi" => 0, "owm_api_key" => "", "weatherapi_api_key" => "",
	"yr_contact" => "https://wordpress.org/plugins/spelhubben-weather/",
]);
update_option("sv_vader_options", sv_vader_sanitize_options($o));
'

# Only Lumiri Weather and nothing else active on the screenshot site.
for p in $(wp plugin list --status=active --field=name); do
	[ "$p" = spelhubben-weather ] || wp plugin deactivate "$p" >/dev/null
done

page() { # slug, title, content
	local id
	id=$(wp post list --post_type=page --name="$1" --field=ID --format=ids)
	if [ -n "$id" ]; then
		wp post update "$id" --post_title="$2" --post_content="$3" --post_status=publish >/dev/null
	else
		id=$(wp post create --post_type=page --post_status=publish --post_name="$1" --post_title="$2" --post_content="$3" --porcelain)
	fi
	echo "$1 -> $id"
}

page forecast 'Weather in Stockholm' '<!-- wp:paragraph --><p>Current conditions, the next hours and the week ahead, combined from SMHI, Yr, Open-Meteo, MET Norway Nowcast and FMI.</p><!-- /wp:paragraph -->
<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Stockholm","place":"Stockholm","layout":"detailed","forecast":"daily","days":5,"hourly":true,"hours":12,"astro":true,"insights":true,"map":false,"stylePreset":"spelhubben","animate":true} /-->'

page map 'Interactive weather map' '<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Gothenburg","place":"Gothenburg","layout":"card","map":true,"mapHeight":420,"mapEngine":"openlayers","forecast":"daily","days":5} /-->'

page sidebar 'Weekend in the archipelago' '<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"48px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%"><!-- wp:paragraph -->
<p>The ferries to Vaxholm and Sandhamn run all winter, and a clear, cold day is the best time for a walk along the shore. Check the wind before you go: the open water between the islands can feel much colder than the city.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>The weather in the sidebar is the Lumiri Weather block placed in a column. The same block works in widget areas and template parts, and classic themes can use the Lumiri Weather widget instead.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Pack layers, a thermos and something to sit on. Daylight is short in December, so plan to be back on the mainland before sunset.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Weather on the islands</h3>
<!-- /wp:heading -->
<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Vaxholm","place":"Vaxholm","preset":"sidebar","map":false,"forecast":"daily","days":3} /-->
<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Sandhamn","place":"Sandhamn","layout":"compact","map":false} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->'

page alerts 'Weather alerts' '<!-- wp:paragraph --><p>Alerts appear automatically when temperature, wind or rain cross the thresholds set in the admin.</p><!-- /wp:paragraph -->
<!-- wp:shortcode -->[spelhubben_weather place="Kiruna" layout="detailed" show_alerts="1" forecast="daily" days="5" map="0"]<!-- /wp:shortcode -->'

page compare 'Compare providers' '<!-- wp:shortcode -->[spelhubben_weather place="Haparanda" comparison="1" providers="openmeteo,smhi,yr,metno_nowcast,fmi" map="0"]<!-- /wp:shortcode -->'

page mobile 'Weather' '<!-- wp:shortcode -->[spelhubben_weather place="Oslo" preset="hero" hourly="1" hours="12" forecast="daily" days="5" astro="1" style_preset="lumiri"]<!-- /wp:shortcode -->'

# Fresh weather data for the screenshots.
wp transient delete --all >/dev/null
echo "Demo site ready."
