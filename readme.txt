=== Lumiri Weather ===
Contributors: spelhubben
Tags: weather, weather forecast, weather widget, weather block, shortcode
Requires at least: 6.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.3.1
Donate link: https://www.paypal.com/donate/?hosted_button_id=CV74CEXY5XEAU
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add current conditions, hourly and daily forecasts, and weather maps to WordPress with a block, shortcode or widget. Five providers need no API key.

== Description ==

**Multiple sources. One weather experience.**

Give readers the weather for the places they care about. Add a compact forecast to an article, put current conditions in a sidebar, or build a weather page with a map and several locations. Lumiri Weather is the new name for Spelhubben Weather.

= Weather that fits your site =

- **Current conditions and forecasts.** Show temperature, wind and precipitation, then add an hourly or daily forecast when readers need to plan ahead.
- **Flexible placement.** Add a block to a post, page or block theme template. Use a classic widget in a theme sidebar, or paste a shortcode wherever your site supports shortcodes.
- **Layouts for different spaces.** Choose an inline reading, a compact card or a detailed forecast. Light, dark and Lumiri styles are available per card.
- **Maps and forecast insights.** Add an interactive OpenStreetMap map or optional summaries of upcoming rain and wind. You can also show sunrise, sunset and moon information.

= Tools for site owners =

- Set your own temperature, wind and rainfall thresholds for weather alerts.
- Build a shortcode and preview the card live before adding it to a page.
- Choose from five weather icon themes.
- Export and import settings when moving your setup between sites.
- Use Performance to check cache activity, recent weather requests and map status.

Swedish and Norwegian Bokmål translations are built in.

= Where it works well =

- **News and media websites** can add a local outlook alongside a story or in a section sidebar.
- **Travel and tourism websites** can put a destination forecast and map on a visitor guide.
- **Local community websites** can display conditions for the town or an upcoming event.
- **Personal blogs** can add a compact weather card to a sidebar or a trip report.
- **Outdoor and recreational websites** can show hourly wind and rain forecasts alongside a route or activity guide.
- **Weather dashboards** can display several locations or compare available providers side by side.

= Five providers without API keys =

Open-Meteo, SMHI, Yr (MET Norway), MET Norway Nowcast and FMI work without API keys. Coverage and available fields vary by location and provider. Use the available sources together for current conditions, or compare them side by side. OpenWeatherMap and WeatherAPI.com are optional and require their own keys.

= Privacy and external services =

Your server sends the selected location to the weather providers and caches responses. Lumiri Weather sets no cookies and adds no analytics.

- **Open-Meteo** receives place names for location lookup and coordinates for hourly and daily forecasts. When enabled for current conditions, it also receives coordinates for that request. The public API used by this plugin is for non-commercial use. [Terms and privacy](https://open-meteo.com/en/terms)
- **SMHI and FMI** receive coordinates or a search area when selected for current conditions. [SMHI terms](https://www.smhi.se/data/om-smhis-data/villkor-for-anvandning) · [FMI licence](https://en.ilmatieteenlaitos.fi/open-data-licence)
- **MET Norway** receives coordinates for Yr and Nowcast. Requests include the contact email or URL if you configure one. [Terms](https://docs.api.met.no/doc/TermsOfService.html) · [Privacy](https://www.met.no/en/About-us/Privacy)
- **OpenWeatherMap and WeatherAPI.com** receive coordinates and the provider key if you enable them. [OpenWeather terms](https://openweathermap.org/guide) · [WeatherAPI terms](https://www.weatherapi.com/terms)
- **OpenStreetMap** receives tile requests directly from visitors’ browsers when an interactive map loads. Requests include tile coordinates and can expose the visitor’s IP address and referrer. [Tile policy](https://operations.osmfoundation.org/policies/tiles/) · [Privacy](https://osmfoundation.org/wiki/Privacy_Policy)
- **Optional tides** send coordinates and a key to WorldTides or your configured endpoint where applicable. NOAA receives the search area and station and date details. [WorldTides terms](https://www.worldtides.info/terms) · [NOAA privacy](https://tidesandcurrents.noaa.gov/privacy.html)
- **WordPress.org** receives a plugin directory query for the recommendations on the settings page. [Privacy](https://wordpress.org/about/privacy/)

See the [external services reference](https://github.com/K3NT4/lumiri-weather/blob/main/Docs/EXTERNAL-SERVICES.md) for all provider policies and request details.

== Installation ==

1. In WordPress, go to **Plugins → Add New Plugin**, search for **Lumiri Weather**, and install and activate it.
2. Open **Lumiri Weather → Settings**. Set your default location and review the Getting Started checklist. Your site needs WordPress 6.8 or later, PHP 7.4 or later, and outgoing HTTPS access for weather requests.
3. Edit a page or post and add the **Lumiri Weather** block. Use the block settings to choose a different location, layout, forecast or map for that instance.
4. To use a shortcode, open **Lumiri Weather → Shortcodes** to build and preview one, or start with `[lumiri_weather]`. To use the classic widget, look for **Lumiri Weather** under **Appearance → Widgets** if your theme offers widget areas.

== Frequently Asked Questions ==

= Will my existing Spelhubben Weather setup keep working? =

Yes. The same WordPress.org listing delivers updates. Your existing settings, blocks and widgets are kept. Use `[lumiri_weather]` in new content. The previous name, `[spelhubben_weather]`, still works in saved content.

= How do I add weather for another location? =

Set the place in the block settings or the shortcode. For example, `[lumiri_weather place="Gothenburg, SE" forecast="daily" days="5"]`. If multiple places share a name, add the country or use coordinates.

= Do I need a map or an API key to get started? =

You can start with one of the five key-free weather sources and a weather card. Add a map in the block settings or use `map="1"` in a shortcode. If the interactive map is unavailable, the card can display a link to the location on OpenStreetMap.

= Can I show weather on a page template or in a sidebar? =

Yes. In a block theme, place the block in a template, template part or sidebar column. Use the Lumiri Weather widget in a classic theme's widget area. The compact layout works well in narrow spaces.

= Are these official weather warnings? =

Lumiri Weather generates alerts when weather data crosses thresholds configured on your site. Check your local weather authority for official warnings.

= Why is the weather missing or out of date? =

Confirm that your site can reach the weather services, that at least one provider covers the location and that any optional API key is valid. Check **Lumiri Weather → Performance** for recent updates. If you use page caching, clear that cache after changing display settings.

= Where can I find more help? =

See the [user FAQ](https://github.com/K3NT4/lumiri-weather/blob/main/Docs/FAQ.md) and [shortcode reference](https://github.com/K3NT4/lumiri-weather/blob/main/Docs/USER-REFERENCE.md). For plugin support, use the [WordPress.org support forum](https://wordpress.org/support/plugin/spelhubben-weather/).

== Screenshots ==

1. Stockholm in the light Lumiri preset, with current conditions, sun and moon, forecast insights, and hourly and daily forecasts.
2. Interactive map of Gothenburg with OpenStreetMap attribution and a five-day forecast.
3. Inline and compact cards in the article, with Sidebar and Compact blocks alongside.
4. Plugin threshold alert for Kiruna based on live conditions.
5. Five weather providers compared side by side for Haparanda.
6. Oslo on a phone, with a horizontally scrollable hourly forecast and a three-day forecast.
7. Selected Lumiri Weather block in the WordPress editor alongside its settings.
8. The Quick Builder generates `[lumiri_weather]` with the `style_preset="lumiri"` option and shows a live weather preview.
9. Getting Started checklist and settings import and export controls.
10. Provider switches, empty API key fields and the MET Norway contact field.
11. Plugin alert thresholds and sample messages.
12. Cache hit rate, API calls, recent updates, active providers and map engine status.
13. Bergen in the dark Lumiri preset with hourly and daily forecasts.

== Changelog ==

= 2.3.1 =

- Thank you to everyone who used, tested, translated and gave feedback on Lumiri Weather this year. Happy new year!
- Fixes alert thresholds on sites that use °F, km/h, mph, knots or inches. Please check your saved limits.
- Tides (experimental) use a nearby NOAA station or none at all, show the site's local time and skip past events.
- FMI uses the nearest weather station and the latest valid readings.
- Short outages no longer hide forecasts for the full cache time or slow down pages with tides.
- Maps keep working when a slider or page builder moves the weather card.
- Settings ask for confirmation before a reset.
- Improves weather icons, wind direction and median readings across providers.
- Shows hundredths of an inch and includes OpenWeatherMap snow in precipitation.
- Reduces map download size and lets the page scroll over maps.
- Adds an alert visibility setting and accessible labels for maps and icons.
- Clears saved settings across multisite on uninstall.

= 2.3.0 =

- Spelhubben Weather becomes Lumiri Weather. Includes the new visual identity, Lumiri card style and primary `[lumiri_weather]` shortcode.
- Adds a scroll hint to narrow hourly forecasts and improves the block and shortcode previews.
- Improves MET Norway Nowcast sample selection and restores experimental NOAA tide predictions.
- Settings exports omit sensitive values by default. Importing an export that omits those values preserves the corresponding settings on the destination site.
- For earlier releases, see the [release history](https://github.com/K3NT4/lumiri-weather/blob/main/Docs/CHANGELOG.md).

== Upgrade Notice ==

= 2.3.1 =
Fixes alert limits for °F, km/h, mph, knots and inches. Check your limits under Lumiri Weather → Alerts after updating. Also improves tides, FMI data and maps. Thank you for using Lumiri Weather this year!

= 2.3.0 =
Spelhubben Weather is now Lumiri Weather. Existing settings, blocks, widgets and shortcodes still work. Settings exports omit sensitive values by default.
