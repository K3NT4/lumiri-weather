# Weather display and configuration reference

For a quick setup, use the [WordPress.org readme](../readme.txt). The reference below covers shortcode attributes, display settings, forecasts, and optional tide data.

## Shortcode examples
```text
[lumiri_weather]
[lumiri_weather place="Gothenburg" layout="compact" map="1" animate="1"]
[lumiri_weather lat="57.7089" lon="11.9746" place="Gothenburg" layout="inline" map="0" show="temp,icon"]
[lumiri_weather place="Umeå" layout="detailed" forecast="daily" days="5" providers="smhi,yr,openmeteo,fmi"]
[lumiri_weather place="Stockholm" comparison="1" providers="openmeteo,smhi,yr,fmi,openweathermap,weatherapi"]
[lumiri_weather place="Stockholm" show="temp,wind,wind_dir,icon" layout="compact" animate="1"]
[lumiri_weather hourly="1" hours="24" layout="compact"]
[lumiri_weather map="1" map_engine="openlayers"]
[lumiri_weather preset="dashboard" hourly="1" map="1"]
```

## Tide data FAQ

- **Q:** How do I enable tide data?
- **A:** Enable `Tides` under Lumiri Weather → Settings, choose a provider (WorldTides, NOAA or Custom) and optionally enter an API key. The Shortcodes page includes an example when tides are enabled.

- **Q:** How do I display tides in a shortcode?
- **A:** Add `extras="tides"` or `tides="1"` to your shortcode, e.g. `[lumiri_weather place="Gothenburg" extras="tides"]`.

- **Q:** Which providers are supported?
- **A:** `WorldTides` (global, requires API key and may be paid), `NOAA` (US-only), or a `Custom endpoint` that returns a simple JSON payload with `events`/`extremes`/`data` arrays (each item with `time`, optional `type` and optional `height`).

- **Q:** I don't see tides — what now?
- **A:** Verify `tides_enabled` is turned on in Settings and that `tide_provider` and any required API key or custom endpoint are set. Use the included `tests/tide_test.php` CLI helper or enable the admin test utility (if added) to verify connectivity. Responses are cached using the plugin cache; clear cache or wait TTL if you just changed settings.


## Icon Themes
The plugin includes multiple icon themes selectable in Settings:
1. **Classic** — Traditional, timeless design
2. **Modern Flat** — Clean, minimalist aesthetic
3. **Modern Gradient** — Contemporary with subtle gradients and shadows
4. **Modern 2026** — A crisp, slightly bolder duotone/stroke style designed for modern dashboards
5. **Modern 3D** — Subtle gradients and drop-shadows for a lightweight 3D appearance

All themes include icons for: sun, partly-cloudy (including an alternate), cloud, fog, rain, sleet, snow, storm/thunder, and hail (where applicable). SVG variants are stored locally in `assets/icons` so no CDN is required.

## Shortcode attributes

- `place` — place name to geocode (used if `lat`/`lon` are absent)
- `lat`, `lon` — coordinates; take precedence over `place`
- `show` — comma list of fields to display (e.g., `temp,wind,icon`). Use `wind_dir` to show wind direction arrow and label.
- `layout` — `inline | compact | card | detailed`
- `preset` — `mini | hero | sidebar | dashboard | forecast-strip` for 2.2-oriented presentation presets
- `comparison` — `1` to show side-by-side provider comparison (ignores `layout`)
- `map` — `1`/`0` to show/hide map
- `map_engine` — `auto | openlayers | leaflet | static`
- `map_height` — map height in px (min 120)
- `providers` — comma-separated provider IDs. Current supported list is shown in the plugin’s Shortcodes admin page so docs and UI stay aligned.
- `animate` — `1`/`0` for subtle animations. The renderer now accepts `1`, `true`, `yes`, or `on` as truthy values.
- `forecast` — `none | daily`
- `days` — number of days (3–10) when `forecast="daily"`
- `hourly` — `1` to show the compact hourly forecast
- `hours` — number of hours (3–24) when `hourly="1"`. Hour labels follow the active site locale.
- `extras` — `moon`, `moon_daily`, or `tides` for existing extra panels. Sunrise/sunset is planned for 2.2, not 2.1.
- `class` — extra CSS class on the wrapper

## Admin Settings
- **Default place** — fallback location (e.g., Stockholm)
- **Cache TTL** — transient lifetime in minutes (default: 10, configurable)
- **Default layout** — `inline`, `compact`, `card`, or `detailed`
- **Map engine** — `Auto`, `OpenLayers`, `Leaflet legacy`, or `Static fallback`
- **Icon style** — Classic, Modern Flat, Modern Gradient, Modern 2026, or Modern 3D
- **Data providers** — enable/disable any combination of 7 sources. Key-required providers stay disabled on fresh installs until configured.
- **Provider API keys** — OpenWeatherMap and WeatherAPI require API keys (stored server-side)
- **Units** — `metric` (°C, m/s, mm), `metric_kmh` (°C, km/h, mm), or `imperial` (°F, mph, in) with optional per-unit overrides
- **Date format** — PHP strtotime format for forecast labels
- **Contact info** (optional) — email or URL to include in User-Agent for MET Norway API as per their guidelines

### Admin UI improvements (settings)
- **Tips panel:** New rotating tips in the Settings page that show short, localizable guidance for admins. Tips rotate at a readable interval and include actionable buttons for `Shortcodes`, `Alerts` and `Performance`.
- **Reset to defaults:** A secure "Reset to defaults" button on the General settings card (nonce-protected) allowing administrators to restore plugin defaults quickly; a success notice confirms the reset.
- **Layout stability:** The Settings, Shortcodes and Performance pages now use page-specific admin grids so long settings forms, provider labels and translated text do not overlap neighboring cards.
- **UI polish:** Compact action buttons, centered layout for actions and badges, improved spacing, and accessibility improvements (aria-live for tip updates). All new admin strings are translation-ready.

## Optional 2.2 panels and appearance

English is the source language. All new interface messages are included in the bundled Swedish (`sv_SE`) and Norwegian Bokmål (`nb_NO`) PHP/MO and block-editor JSON catalogs; WordPress selects them using the site or user language.

The new panels and style presets are off by default and available through shortcode, block controls, classic widget controls and the admin shortcode builder/preview. The Lumiri Weather pattern category includes a weather card, forecast row, weather/map and sun/moon combinations.

```text
[lumiri_weather astro="1"]
[lumiri_weather extras="astro,moon,moon_daily" forecast="daily"]
[lumiri_weather insights="1" hourly="1" hours="24"]
[lumiri_weather preset="hero" style_preset="lumiri"]
[lumiri_weather preset="forecast-strip" style_preset="neutral" hourly="1"]
```

`preset` selects a layout: `mini`, `hero`, `sidebar`, `dashboard`, `forecast-strip`. `style_preset` independently selects `light`, `dark`, `neutral`, `spelhubben` (labelled "Lumiri"; `lumiri` is an alias) or `compact`; an empty/invalid value retains the default appearance. An explicit `theme="light|dark"` overrides a conflicting light/dark style. Compact styling adjusts spacing without removing data. Inline layout continues to omit the larger forecast and optional panels. Mini retains its existing compact behavior and hides map/forecast surfaces.

The astro panel calculates solar events locally for the solar cycle whose noon falls on the date in the **site timezone**, shown in the panel. Sunrise/sunset include dates and belong to the same cycle as day length, even when the place is far from the site's timezone. Polar conditions have explicit messages. Moon phases reuse the existing mean-month approximation; the next main-phase time is an estimate, not precision ephemeris data. A rounded current moon label can match an upcoming main phase. No astronomy API/key is needed.

Insights use up to 24 hours of forecast data in m/s/mm, require at least six consecutive complete future hourly rows, and use complete upcoming hours rather than the partly elapsed current hour. Missing, invalid, gapped or stale data produces an explanatory fallback. Mostly dry means less than 0.1 mm per hour for at least two consecutive hours. Rain later means at least 0.2 mm in a forecast hour at least two hours ahead following two initially dry hours. Wind is compared only within the available forecast; these are forecast summaries, not probabilities, warnings or guarantees. Requesting insights alone does not force the hourly timeline to display. `hours="3-24"` still controls displayed cards.

## Privacy & Data Handling
- Weather and geocoding results are cached server-side; minimal administrator map status reports expire after seven days.
- **No cookies** set by the plugin itself
- **No tracking or analytics** by the plugin; interactive maps contact third-party tile servers.
- **Server-side caching only** — all data stored in WordPress transients (database)
- **External requests clearly documented:**
  - Open-Meteo (weather, geocoding) — public APIs, no authentication
  - SMHI (Swedish Meteorological Institute) — public weather API
  - MET Norway/Yr (weather) — public API, optional contact info
  - MET Norway Nowcast — public short-range nowcast API, optional contact info
  - FMI (Finnish Meteorological Institute) — public API
  - OpenWeatherMap (if enabled) — requires API key (stored server-side)
  - WeatherAPI.com (if enabled) — requires API key (stored server-side)
  - OpenStreetMap (maps only) — client-side tile requests from local OpenLayers/Leaflet code

  ### Tide data

  - **WorldTides** — Global tide API (https://www.worldtides.info). Often requires an API key and may have paid tiers for higher limits. If you choose WorldTides, add your API key in the plugin Settings (Lumiri Weather → Settings → Tide provider).
  - **NOAA CO-OPS** — Free tide/station data for US coastal locations only. NOAA CO-OPS uses a nearby US station for tide predictions.
  - **Custom endpoint** — If you operate a public tide API or proxy you can enter an HTTPS endpoint URL in Settings. Private and loopback network targets are blocked to prevent SSRF. The plugin calls the endpoint with `lat` and `lon` query parameters and accepts common JSON shapes including `extremes`, `events` or `data` arrays with `time`/`date`, `type` and optional `height` fields. If your endpoint requires a key, set it in the `API key` field in Settings.

  How to enable tides:

  - Go to Lumiri Weather → Settings.
  - Under "Tides" enable tide data and choose a provider (`WorldTides`, `NOAA` or `Custom`).
  - Add API key if required (WorldTides) and/or a `Custom endpoint` URL.
  - In shortcodes add `extras="tides"` or `tides="1"` to show tide events. In the Gutenberg block, enable "Show tides" in the block inspector.

  Caching and limits:

  - Tide responses are cached (TTL configurable in Settings). If using a paid provider, be mindful of request limits and set a suitable cache TTL to avoid unnecessary API calls.
  - For inland locations or where tide providers are unavailable the plugin will gracefully skip tide output.

### WorldTides example

Example cURL request to WorldTides (replace YOUR_KEY):

```bash
curl "https://www.worldtides.info/api/v3?extremes=true&lat=57.7000&lon=11.9667&key=YOUR_KEY"
```

Typical minimal response shape (JSON):

```json
{
  "status": 200,
  "timezone": "Europe/Stockholm",
  "extremes": [
    {"dt": 1670000000, "date": "2026-01-01T03:12:00Z", "type": "High", "height": 1.23},
    {"dt": 1670020000, "date": "2026-01-01T09:20:00Z", "type": "Low",  "height": 0.12}
  ]
}
```

If you use WorldTides, add your API key in Lumiri Weather → Settings → Tide provider, and choose `WorldTides` as the provider.

For full transparency, see [the external service notes](CONSENT_API_AUDIT.md) in the repository root.

## Additional configuration questions

### What timezone and accuracy does astronomy use?
The sun/moon panel uses the WordPress site timezone, explicitly shown in the panel, rather than automatically selecting the location’s timezone. Sunrise, sunset and day length belong to the same solar cycle; event dates clarify adjacent-day events. Polar day/night are handled explicitly. Moon phases and the next main phase use an approximation, not precision astronomical predictions. Existing `extras="moon"` and `extras="moon_daily"` remain supported; `phase` and `illumination` are not `show` fields.

### How are forecast insights calculated?
Insights use complete future hourly forecasts within the next 24 hours, requiring at least six consecutive complete hours with wind in m/s and precipitation in mm. Missing, invalid, gapped or stale data produces an explanatory fallback. A mostly dry period requires less than 0.1 mm per hour for at least two consecutive hours; rain later requires at least 0.2 mm in an hour at least two hours ahead after two initially dry forecast hours. Wind peaks are relative to the available forecast. These summaries provide no probabilities or guarantees and are not weather warnings. Enabling insights alone does not display the hourly timeline.

### What do map diagnostics mean?
The static map fallback is included in the server-rendered HTML, even when JavaScript is blocked or never loads. With valid coordinates it includes an OpenStreetMap link. Performance shows administrator-only, rate-limited map diagnostics: the latest status and a separate latest error, retained for up to seven days. Reports store fixed status codes, engine names and timestamps, not visitor identities or raw browser errors. Guests do not report. This is not live monitoring and cannot identify the exact plugin blocking a script.

### How do support and review reminders work?
Support and bug reports: https://github.com/K3NT4/lumiri-weather/issues. Reviews are voluntary: https://wordpress.org/plugins/spelhubben-weather/#reviews. A discreet settings link and a reminder 14 days after the first administrator visit after installation (or upgrading from a version without the reminder) appear only on the plugin’s own admin pages. Choose “No thanks” to permanently dismiss the reminder for the whole site, including after updates; the optional settings link remains. There is no frontend popup, tracking or background request for reviews; reviewing or dismissing has no effect on plugin functionality.

### Where does the data come from?
From public APIs such as Open-Meteo, SMHI, Yr/MET Norway, MET Norway Nowcast, **FMI** (Finnish Meteorological Institute), OpenWeatherMap, and WeatherAPI.com. You choose providers under **Lumiri Weather → Settings** or per block/shortcode/widget via the `providers` attribute.

### Do I need an API key?
Usually no. Open-Meteo, SMHI, Yr/MET Norway, MET Norway Nowcast, and FMI do not require keys. OpenWeatherMap and WeatherAPI.com do require API keys, and for Yr/MET Norway it’s recommended to include contact info (email/URL) in **Lumiri Weather → Settings → Yr contact/UA** so your User-Agent is compliant.

### Block, shortcode or widget — what’s the difference?
All three render the same UI. Use the **block** in the block editor, the **shortcode** in classic content areas, and the **widget** in sidebars (Appearance → Widgets). Each lets you override global defaults.

### How do place and coordinates work?

If `lat` and `lon` are provided they take precedence. Otherwise the plugin geocodes the `place` string (e.g. `place="Umeå"`). Set a global default place in settings.

### Tide (experimental)

If you're testing experimental tide support:

- **Enabling:** Turn on `Tides` in Lumiri Weather → Settings and select a provider (WorldTides, NOAA or Custom endpoint). WorldTides typically requires an API key.
- **Shortcode:** Use `extras="tides"` or `tides="1"` to show tide events, e.g. `[lumiri_weather place="Gothenburg" extras="tides"]`.
- **Providers:** WorldTides (global, commercial), NOAA Tides & Currents (US only), or supply a custom endpoint that returns JSON with `events`/`extremes`/`data` arrays (items should include `time`, and optionally `type` and `height`).
- **Troubleshooting:** Use `tests/tide_test.php` to validate provider responses and caching. Ensure provider settings and API key are correct; tide results are cached according to the configured TTL.

### What fields can I show/hide?
Use `show="temp,wind,icon"` (comma separated). Defaults are set in settings. Add `wind_dir` to show wind direction arrow and label.

### How do layouts work?
Choose `layout="inline|compact|card|detailed"`. “Detailed” supports the multi-day forecast row.
### Can I see individual provider data (for comparison)?
Yes! Use `comparison="1"` to show all enabled providers' data side-by-side. Useful for debugging or comparing which providers are available in your location.
Example: `[lumiri_weather place="Stockholm" comparison="1" providers="openmeteo,smhi,yr,fmi,openweathermap,weatherapi"]`

### What icon themes are available?
The plugin offers multiple themes: **Classic** (traditional), **Modern Flat** (clean, minimalist), **Modern Gradient** (contemporary with subtle gradients), **Modern 2026** (duotone/stroke modern style), and **Modern 3D** (subtle gradients + drop-shadows). Choose in **Lumiri Weather → Settings → Icon style**. All themes include icons for sun, partly-cloudy (including alternate), cloud, fog, rain, sleet, snow, storm/thunder, and hail where applicable.

### How do I enable the map and set its size?
`map="1"` shows a smart OpenStreetMap-powered map. By default `map_engine="auto"` tries OpenLayers first, then Leaflet legacy, then a static fallback with coordinates and an OSM link. You can force `map_engine="openlayers|leaflet|static"`. Control height with `map_height="240"` (px). Global defaults exist in settings.

### How do I get an hourly forecast?
Set `hourly="1"` and optionally `hours="3–24"`. Example: `hourly="1" hours="24"`. Hour labels follow the active site locale, such as 24-hour time for Swedish/Norwegian sites.

### How do I enable animations?
`animate="1"` adds subtle UI animation. Global default is in settings. The renderer also accepts `true`, `yes`, or `on` as truthy values for convenience.

### How do I get a daily forecast?
Set `forecast="daily"` and `days="3–10"`. Example: `forecast="daily" days="5"`.

### How do I use moon phase?
Use `extras="moon"` to show moon phase in the weather meta area. Use `extras="moon_daily"` together with `forecast="daily"` to show moon information in the daily forecast. Example: `[lumiri_weather extras="moon"]`.

### Can I mix providers and get a consensus?
Yes. Set `providers="smhi,yr,openmeteo,fmi"` (order doesn’t matter). The plugin calculates a simple consensus across available providers for the displayed fields.

### Units & format?
Pick a preset with `units="metric|metric_kmh|imperial"`. You can override parts via `temp_unit="C|F"`, `wind_unit="ms|kmh|mph"`, `precip_unit="mm|in"`, and `date_format` for forecast labels. All have global defaults in settings (**Units & format** section).

### Caching — how long is data stored?
Responses are cached with WordPress transients. Change TTL (minutes) in settings. Clear via the **Clear cache** button on the Performance page (Settings → Performance) or by changing attributes (which creates a new cache key).

### Does it work without JavaScript?
Yes, rendering is server-side. Interactive maps require JS, but the map area can fall back to a static status with coordinates and an OpenStreetMap link.

### Translations?
The plugin is fully translatable. **Included translations:** **Swedish (sv_SE), Norwegian Bokmål (nb_NO)**. Strings are also available on translate.wordpress.org. Bundled translation files live in `/languages` and include `.pot`, `.po`, `.mo`, `.l10n.php`, and block editor JSON files.

### GDPR / privacy?
The plugin does not set cookies by itself. If you enable the map, OpenStreetMap tiles are requested client-side by the local OpenLayers/Leaflet runtime. Mention OSM in your privacy notice if needed.

### Troubleshooting tips
- Nothing shows: check that at least one provider is selected in settings.
- Wrong location: provide exact `lat`/`lon` or a more specific `place` (e.g. “Uddevalla, SE”).
- Map not visible: ensure `map="1"` and that your theme/container is wide/tall enough; increase `map_height`.
- Rate limiting: reduce refreshes or increase cache TTL.
