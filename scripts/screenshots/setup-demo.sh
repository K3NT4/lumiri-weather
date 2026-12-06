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
here="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
theme_root="$(wp eval 'echo get_theme_root();' --skip-plugins --skip-themes)"
theme_dir="$theme_root/lumiri-weather-demo"
mkdir -p "$theme_dir"
cp "$here"/demo-theme/{style.css,editor.css,functions.php,index.php} "$theme_dir/"
cp "$here/../../Docs/brand/lumiri-weather-logo-dark.png" "$theme_dir/logo.png"
wp theme activate lumiri-weather-demo >/dev/null
wp plugin activate spelhubben-weather >/dev/null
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
	"default_ort" => "Stockholm", "date_format" => "D j/n", "cache_minutes" => 15, "default_layout" => "card",
	"map_default" => 1, "map_engine" => "auto", "icon_style" => "modern-gradient",
	"prov_openmeteo" => 1, "prov_smhi" => 1, "prov_yr" => 1, "prov_metno_nowcast" => 1, "prov_fmi" => 1,
	"prov_openweathermap" => 0, "prov_weatherapi" => 0, "owm_api_key" => "", "weatherapi_api_key" => "",
	"tide_api_key" => "", "tide_custom_endpoint" => "", "tides_enabled" => 0, "tides_admin_visible" => 0,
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

page forecast 'Weather in Stockholm' '<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Stockholm","place":"Stockholm","layout":"detailed","forecast":"daily","days":5,"hourly":true,"hours":8,"astro":true,"insights":true,"map":false,"stylePreset":"spelhubben","theme":"light"} /-->'

page map 'Interactive weather map' '<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Gothenburg","place":"Gothenburg","layout":"card","map":true,"mapHeight":390,"mapEngine":"openlayers","forecast":"daily","days":5,"theme":"light"} /-->'

page sidebar 'Weather in the archipelago' '<!-- wp:html -->
<div class="demo-columns">
  <article class="demo-column">
    <h2>Stockholm’s ferry terminals</h2>
    <p>Check conditions on the mainland before heading out to the islands.</p>
    <p>Strömkajen, Stockholm</p>
    [lumiri_weather place="Stockholm" layout="inline" map="0" show="temp,wind,icon" theme="light"]
    <p>Vinterhamnen, Stavsnäs</p>
    [lumiri_weather place="Stavsnäs" lat="59.2884" lon="18.6959" layout="compact" map="0" theme="light"]
  </article>
  <aside class="demo-column" aria-label="Island weather">
    <h2>Out on the islands</h2>
<!-- /wp:html -->
<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Vaxholm","place":"Vaxholm","preset":"sidebar","map":false,"forecast":"daily","days":3,"theme":"light"} /-->
<!-- wp:spelhubben-weather/spelhubben-weather {"ort":"Sandhamn","place":"Sandhamn","layout":"compact","map":false,"theme":"light"} /-->
<!-- wp:html -->
  </aside>
</div>
<!-- /wp:html -->'

page alerts 'Weather threshold alerts' '<!-- wp:html --><p class="demo-intro">Lumiri Weather checks live conditions against the thresholds set for this site. Check your local weather authority for official warnings.</p><!-- /wp:html -->
<!-- wp:shortcode -->[lumiri_weather place="Kiruna" layout="detailed" show_alerts="1" forecast="daily" days="5" map="0" theme="light"]<!-- /wp:shortcode -->'

page compare 'Compare weather sources' '<!-- wp:shortcode -->[lumiri_weather place="Haparanda" lat="65.835" lon="24.136" comparison="1" providers="openmeteo,smhi,yr,metno_nowcast,fmi" map="0" theme="light"]<!-- /wp:shortcode -->'

page mobile 'Weather in Oslo' '<!-- wp:shortcode -->[lumiri_weather place="Oslo" layout="card" map="0" hourly="1" hours="6" forecast="daily" days="3" style_preset="lumiri" theme="light"]<!-- /wp:shortcode -->'

page dark 'Bergen in dark mode' '<!-- wp:shortcode -->[lumiri_weather place="Bergen" layout="detailed" map="0" hourly="1" hours="8" forecast="daily" days="5" style_preset="lumiri" theme="dark"]<!-- /wp:shortcode -->'

wp option update show_on_front page >/dev/null
wp option update page_on_front "$(wp post list --post_type=page --name=forecast --field=ID --format=ids)" >/dev/null

# Fresh weather data for the screenshots.
wp transient delete --all >/dev/null
echo "Demo site ready."
