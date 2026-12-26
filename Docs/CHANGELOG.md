# Release history

This archive preserves the GitHub changelog and the fuller WordPress.org entries. Some historical entries overlap. See [the current plugin readme](../readme.txt) for the latest user-facing summary.

## GitHub changelog

### 2.3.1 (Unreleased)
- **Added** A dismissible thank-you on plugin administration screens through January 31, 2027. The review reminder waits until the message is dismissed or expires.
- **Fixed** Alert fields and explanations use the selected units. Saved thresholds remain metric and unchanged fields retain their precision. Check existing limits after upgrading. The Alerts page now includes a visibility checkbox.
- **Fixed** NOAA uses a weekly station index and skips locations more than 50 km from a prediction station. Tide panels show up to five upcoming events in the site timezone.
- **Fixed** Failed tide requests, empty forecasts and provider comparisons with request failures retry after two minutes. Tide caches distinguish providers and custom endpoints.
- **Fixed** FMI readings come from the closest station. Missing readings and observations older than two hours are ignored.
- **Fixed** Yr symbols and precipitation or cloud cover supply missing icons. Even samples use the midpoint and wind direction uses a circular mean. OpenWeatherMap precipitation includes snow. Inches display two decimals.
- **Improved** Maps survive DOM moves and reinitialize after removal. OpenLayers is minified and leaves wheel scrolling to the page. Maps and standalone weather icons have accessible names.
- **Fixed** Reset confirms API key removal, rotates the cache salt and shows a success notice. Uninstall clears each site on multisite. The block asset version follows the plugin version.

### 2.3.0 (Released)
- **Changed:** Spelhubben Weather is now **Lumiri Weather** (*Multiple sources. One weather experience.*). Admin menu, page titles, block, widget, pattern category and WPBakery element use the new name. New icons and banners; branded admin header with a "Formerly Spelhubben Weather" note during the transition (filter `sv_vader_show_former_name` to hide it).
- **Kept:** WordPress.org slug `spelhubben-weather`, plugin folder and main file, text domain, `sv_vader_options` and all other options, `[spelhubben_weather]`, block `spelhubben-weather/spelhubben-weather`, block patterns, widget, the `spelhubben` style preset key and CSS class, hooks, AJAX actions, admin page slugs and transient keys. No migration runs.
- **Added:** `[lumiri_weather]` as the primary shortcode; `style_preset="lumiri"` alias for the brand style; block keywords `lumiri` and `spelhubben`.
- **Changed:** One User-Agent, `Lumiri-Weather/<version> (+https://wordpress.org/plugins/spelhubben-weather/)`, for every provider and the WordPress.org plugin list (previously four fixed strings; the plugin list also sent the site URL). NOAA requests use `application=lumiri-weather`.
- **Security:** Settings exports leave out API keys, the custom tide endpoint, the MET Norway contact and `cache_salt` unless the administrator opts in for that export (with a warning). Imports keep saved keys that the file does not contain, never import `cache_salt`, ignore unknown or non-scalar values and reject files without settings; older exports still import, and an explicitly empty value still clears a key. Import notices use fixed messages instead of text from the URL. New filter `sv_vader_sensitive_option_keys`. If you have shared an exported settings file, consider renewing the API keys it contained.
- **Fixed:** Norwegian icon style hint was in Swedish. The shortcode preview no longer accepts the removed `[sv_vader]` tag.
- **Fixed:** NOAA tide predictions (experimental) failed with HTTP 400 because NOAA now requires a datum; requests use `datum=MLLW`. New network-free `tests/noaa_test.php`.
- **Fixed:** MET Norway Nowcast selects the nearest usable sample when closer radar-only steps contain no supported current conditions.
- **Improved:** Narrow hourly forecasts show a swipe and scroll hint.
- **Fixed:** The block preview in the editor turned dark with the light "Modern" admin colour scheme (default in WordPress 7): `body.admin-color-modern` was treated as dark mode.
- **Fixed:** Performance page "Recent updates" compared the stored UTC time with local time, so ages were off by the site's UTC offset.
- **Improved:** Admin polish within WordPress conventions: `.wp-header-end` after the branded header (notices no longer split it), aligned button icons, wider select and unit fields, stacked API key fields, description colour `#646970` (WCAG AA), opaque sticky toolbar, live preview with the admin font and automatic height, wind units shown as m/s, km/h or kn on the Alerts page.
- **Tooling:** `scripts/screenshots/` captures the WordPress.org screenshots with Playwright from a test site (not in the plugin zip).
- **Release process:** WordPress.org readme/asset updates are manual only and refuse an unreleased Stable tag; release deploys run only for `vX.Y.Z` tags whose version matches the plugin. New `tests/rebrand_test.php` locks the backward-compatible identifiers.
- **Translations:** Swedish and Norwegian Bokmål updated; the product name is not translated.

### 2.2.5 (2026-11-25)
- **Fixed:** SMHI weather data loads again. SMHI retired the `pmp3g` forecast API (it now returns 404), so SMHI contributed no data. The provider now uses SMHI's `snow1g/version/1` point forecast; points outside SMHI's grid report "No coverage".
- **Fixed:** The documented shortcode attributes `units`, `temp_unit`, `wind_unit`, `precip_unit` and `date_format` were dropped by the shortcode handler. They are now forwarded, as is `show_moon_daily`.
- **Fixed:** Daily Open-Meteo forecasts use the location's timezone (`timezone=auto`) instead of `Europe/Stockholm`, so day boundaries are correct outside Sweden.
- **Fixed:** Classic widgets without a per-widget wind unit follow the global wind unit setting.
- **Fixed:** "Clear cache" saved the raw stored option through the settings sanitizer, which could switch off FMI, MET Norway Nowcast and the default map on sites whose saved settings predated those options. Saving the settings form also reset the cache salt and could resurrect cleared cache entries.
- **Fixed:** Possible fatal error when tides were enabled and geocoding failed (`WP_Error` was read as an array).
- **Fixed:** Admin pages followed the operating system's dark mode while wp-admin stays light, making headings and field labels unreadable. Admin pages now use the light wp-admin palette.
- **Fixed:** React "unique key" warning from the block's "Show fields" toggles.
- **Fixed:** Uninstall no longer deletes every option starting with `spelhubben_`, which could include options from other Spelhubben plugins.
- **Improved:** Cache hit/miss statistics are buffered and written once per request on `shutdown` instead of one option update per cached lookup. Unknown places (1 hour) and geocoding failures (2 minutes) are cached.
- **Compatibility:** Tested with WordPress 7.2 RC3: iframed block editor with server-side preview, inspector controls, patterns, shortcode, classic widget, OpenLayers/Leaflet/static maps and all admin pages, plus WordPress Plugin Check (no findings). No changes were needed for the 7.2 editor component, admin SVG icon, REST API, Interactivity API or jQuery Migrate updates.
- **Compatibility:** Verified PHP 8.6: lint, all test suites and a WordPress 7.2 bootstrap rendering every output type with all deprecation notices enabled.
- **Maintenance:** CI lints and tests on PHP 8.6 as well. New network-free `tests/maintenance_test.php` covers the real service layer. Development dependency `fflate` updated to 0.8.3 (indirect via `ol`; not part of the built assets, which are byte-identical).
- **Documentation:** `Tested up to` updated to WordPress 7.2.

### 2.2.0 (2026-11-19)
- **Added:** Voluntary review link and dismissible reminder on the plugin’s admin pages after 14 days; no tracking or frontend popup.
- **Added:** Optional sun/moon panel with sunrise, sunset, day length, polar day/night and estimated next main moon phase. Existing moon extras remain supported.
- **Added:** Conservative forecast insights for mostly dry periods, strongest forecast wind and rain later, with a fallback when hourly data is insufficient.
- **Added:** Separate visual style presets (`light`, `dark`, `neutral`, `spelhubben`, `compact`) alongside the existing layout presets (`mini`, `hero`, `sidebar`, `dashboard`, `forecast-strip`).
- **Improved:** Responsive hourly timeline with dates, labelled precipitation/wind, keyboard scrolling and local site-time display.
- **Added:** Weather card, forecast row and astro block patterns; existing weather/map and forecast patterns retained and available through the editor REST API.
- **Fixed:** Current/hourly Open-Meteo wind explicitly requests m/s. Hourly timestamps use UTC and precipitation is aligned with the upcoming card interval; cache schemas prevent reuse of old units/times.
- **Fixed:** Static map fallback is rendered in HTML, including when map JavaScript never loads. Strict coordinate checks and readable dark fallback.
- **Added:** Administrator-only map status reporting with capability/nonce checks, bounded calls, minimal data and separate latest-error display.
- **Improved:** Block editor previews support per-block map engine overrides regardless of the global engine.
- **Maintenance:** Extended standalone PHP/JavaScript tests, Swedish/Norwegian catalogs, and isolated asset builds during release checks.

###  2.1.7 (2026-11-09)
- **Fixed:** Weather placed outside the page content (theme sidebar, widget area, template) lost its styling, icon, wind arrow and map on pages other than the one containing the shortcode. Assets are now also loaded at render time.
- **Improved:** Map scripts load only for instances that show a map and only for the engine needed (OpenLayers, Leaflet, or both for `auto`; none for `static` or `map="0"`).
- **Improved:** All weather API requests share one HTTP helper (8 s timeout, identifying User-Agent).
- **Improved:** A failure of all providers is cached for 2 minutes to avoid repeated slow requests.
- **Added:** "Getting started & requirements" checklist on the settings page and a one-time notice after activation.
- **Documentation:** New Requirements section in the readme files.
- **Maintenance:** Merged duplicated content detection; new regression tests for render-time loading, per-engine map assets, the HTTP helper and the setup checklist.
- **Translations:** New admin strings translated to Swedish.

###  2.1.6 (2026-10-25)
- **Compatibility:** Verified PHP 7.4 through PHP 8.5. The codebase passes PHP lint and the regression suite on PHP 8.5 with all deprecation notices enabled, and uses no deprecated or removed PHP features.
- **Maintenance:** CI now lints and runs the regression suite against PHP 7.4, 8.1, 8.2, 8.3, 8.4 and 8.5.
- **Maintenance:** Regression tests no longer call the PHP 8.5-deprecated `ReflectionMethod::setAccessible()` on PHP 8.1+.
- **Documentation:** Added PHP compatibility notes and corrected the `Tested Up To` WordPress version in the README.

###  2.1.5 (2026-09-07)
- **Fixed:** Incomplete installed language packs no longer leave wind, moon and other translated labels in English when bundled translations are available.
- **Fixed:** PHP and JavaScript catalogs preserve existing translations and use bundled messages to fill gaps, including after WordPress locale changes.
- **Improved:** Bundled translations are discovered by locale filename without a Swedish/Norwegian allowlist, supporting new languages and variants such as `de_DE_formal`.
- **Fixed:** Weather and location caches now distinguish full WordPress locales so language variants do not share translated results.
- **Fixed:** API language selection no longer forces non-Nordic languages to English. OpenWeatherMap and WeatherAPI use provider-specific language mappings, with English fallback for unsupported languages.
- **Improved:** Map fallback messages are translatable on the frontend, in the block editor and in admin previews; Swedish and Norwegian translations are included. Preview script data safely escapes translated text.
- **Maintenance:** Added translation compatibility checks for PHP/MO/JSON catalogs, custom overrides, locale switching, API languages and cache isolation, plus CI coverage using WordPress 6.8 and the latest release. Fixed Windows path handling in the regression test harness.
- **Documentation:** Updated the translation template and instructions for compiled catalogs, JavaScript translations, custom file locations and adding new locales.

###  2.1.4 (2026-08-13)
- **Security:** Custom tide endpoints now require HTTPS and use WordPress's SSRF-safe HTTP client, blocking private and loopback network targets.
- **Security:** API key fields are masked and opt out of browser credential autofill.
- **Security:** Hardened generated moon markup output and resolved WordPress Plugin Check security and internationalization findings.
- **Compatibility:** Verified plugin activation, Gutenberg block insertion in the iframed editor, server-side block rendering, shortcodes, maps, frontend assets, and browser JavaScript with WordPress 7.1 RC2.
- **Maintenance:** Replaced the deprecated clean-css/glob build chain with esbuild, refreshed the dependency lockfile, and confirmed that npm reports no vulnerabilities or deprecated packages.
- **Documentation:** Updated the release notes and `Tested up to` metadata for WordPress 7.1. Obsolete live-demo links are no longer included because the hosted demo is unavailable.

###  2.1.3 (2026-07-17)
- **Fixed:** Gutenberg blocks can explicitly disable the map even when maps are enabled globally.
- **Fixed:** Admin menus and settings are no longer registered twice.
- **Fixed:** Saving the main settings page now preserves alert thresholds and hidden tide provider settings.
- **Fixed:** Classic widget forms no longer emit PHP warnings for missing alert or daily moon defaults.
- **Improved:** Translation loading now runs on `init` for WordPress 6.7+ compatibility.
- **Improved:** Added regression coverage for the WordPress compatibility fixes.

###  2.1.2 (2026-05-31)
- **Improved:** WordPress 7.0 compatibility by moving the Gutenberg block and legacy block registration to Block API v3.
- **Fixed:** Block editor previews now load Spelhubben Weather content assets inside the iframed editor.
- **Improved:** Plugin metadata and asset versions now target WordPress 7.0 while keeping the minimum requirements at WordPress 6.8 and PHP 7.4.

###  2.1.0 (2026-05-03)
- **Added:** Central provider registry shared by settings, renderer, shortcode/block/widget surfaces, diagnostics and documentation.
- **Added:** Real MET Norway Nowcast 2.0 current-weather provider with explicit `ok`, `missing_key`, `no_coverage`, `request_failed`, and `no_data` diagnostics.
- **Added:** Compact hourly forecast via Open-Meteo using `hourly="1"` and `hours="3-24"` (default `24`).
- **Changed:** Removed the external Leaflet CDN fallback. Map scripts and vendor assets are now local-only.
- **Changed:** OpenWeatherMap and WeatherAPI are disabled by default on fresh installs until API keys are configured.
- **Added:** Smart map foundation for 2.2 with OpenLayers, Leaflet legacy mode, static fallback, `map_engine`, and map diagnostics in Performance.
- **Improved:** Shortcode, Gutenberg block and widget parity for hourly forecast, tides, presets and map engine attributes.
- **Fixed:** Admin settings layout no longer overlaps on wider forms, and bundled textdomain/script translations load consistently from `/languages`.
- **Improved:** Hourly forecast time labels now use a locale-aware compact format, e.g. `13:00` for Swedish/Norwegian sites and `1:00 PM` for US English.
- **Improved:** CI now separates PHP lint, regression tests, asset-sync checks and release checks.

###  2.0.4 (2026-04-17)
- **Added:** Admin settings for OpenWeatherMap and WeatherAPI keys, with runtime requests now passing the correct key/query parameters and refusing key-required providers when keys are missing.
- **Fixed:** Provider docs, admin text, shortcode reference, and settings guidance now match the actual 7-provider matrix and API-key requirements.
- **Fixed:** `map_height` is now clamped in the renderer too, so shortcode/block/widget overrides consistently honor the documented 120px minimum.
- **Fixed:** Shortcodes admin/provider docs were unified and the Quick Builder now uses the same provider list as the shortcode reference.
- **Fixed:** Shortcodes admin layout was rebalanced so the examples column stays readable and the Quick Builder wraps more cleanly.
- **Improved:** Provider cache keys are now normalized by provider order, which improves cache hits for logically identical provider sets.
- **Improved:** Added a reproducible asset build flow for `map.min.js` and `style.min.css`, plus lightweight regression and release-check scripts for repo maintenance.
- **Improved:** Clarified consent/privacy guidance for optional Leaflet/OpenStreetMap map fallback behavior.

###  2.0.3 (2026-03-16)
- **Fixed:** Added default `units` and `yr_contact` values to options to remove undefined index notices on fresh installs.
- **Fixed:** Widget now initializes options before rendering so `wind_unit` fallback no longer triggers notices.
- **Fixed:** Admin attribution checker now sends the localized AJAX nonce (no more `nonce is not defined` JS error).
- **Fixed:** Rebuilt `assets/map.min.js` from the source to remove the stray syntax error and keep in sync with `map.js`.

###  2.0.2 (2026-03-11)
- **Urgent Fix:** Included `assets/vendor` in distribution packages by adjusting packaging ignore rules. This prevents missing Leaflet vendor files after packaging/deploy.
- **Fixed:** Ensured admin/public asset versioning is consistent with the plugin version constant.
- **Improved:** Documentation updated to describe the packaging fix and recommended deploy steps.

###  2.0.1 (2026-03-11)
 - **Fixed:** Minor asset/enqueue edge-case causing Leaflet/map to fail loading on some paginated or special views where `$post` is not available.
 - **Fixed:** Small admin asset versioning inconsistency corrected (plugin version constant updated).
 - **Improved:** Documentation and package metadata updated to reflect the new release.

###  2.0.0 (2026-03-08)
- **Fixed:** Leaflet map now loads correctly on paginated, archive and guest pages where the global `$post` may be unavailable. The assets loader scans the main query for shortcodes/blocks to ensure scripts/styles are enqueued.
- **Changed:** Plugin version bumped to `2.0.0`.

###  1.9.9 (2026-02-27)
- **Fixed:** Leaflet/map is now displayed correctly even for guests and special pages where $post is not set (fallback to get_queried_object()).

###  1.9.8
- **Fixed:** Fixed an issue where the Leaflet map could fail to load on live/optimized sites due to script handle conflicts with themes or other plugins.
- **Improved:** Renamed Leaflet asset handles to unique, plugin-specific names to prevent collisions and ensure correct dependency resolution.
- **Improved:** Removed forced defer handling for Leaflet/map scripts to avoid broken load order when caching/optimization plugins are active.
- **Improved:** Improved map initialization logic to prevent infinite retry loops and reduce console spam when Leaflet isn’t available.
- **Improved:** Kept Leaflet/map assets conditionally loaded only on pages where the widget/block/shortcode is actually rendered.

### v1.9.7 (2026-01-30)
 - **Experimental:** Tide support added for testing — opt-in feature. Adds support for WorldTides (API key), NOAA (US-only), and a configurable custom endpoint. Shortcode support via `extras="tides"` or `tides="1"`. Admin visibility can be toggled while rolling out to selected users. Responses are cached; configure TTL in Settings.


### Asset Loading Optimization
- Core CSS/JS load when the page content has the shortcode/block/widget and also at render time, so output in sidebars and widget areas is styled everywhere
- Map assets (OpenLayers/Leaflet) load only for instances that show a map, and only the engine that is needed
- Eliminates unnecessary 404 errors on pages without weather widget
- Added `.htaccess` files to ensure correct MIME types for static assets
- Improved page load performance by reducing asset requests on non-weather pages
- If the map loads in staging but not in production: exclude the plugin’s OpenLayers/Leaflet/map scripts from “Delay JS” / “Defer JS” features in your cache/optimization plugin.

### Settings Page Speed
- **Before:** 3-15 seconds (waiting for WP.org plugin showcase)
- **After:** <500ms (lazy-loaded via AJAX)
- **Improvement:** 6-30x faster initial load

### Memory & AJAX Optimization
- Fixed event listener memory leaks with proper cleanup
- Optimized admin JavaScript debounce (400ms → 600ms)
- 50% reduction in AJAX calls during live preview

### Caching Strategy
- 10-minute weather data cache (configurable)
- 7-day geocoding cache with language awareness
- 24-hour plugin showcase cache
- Server-side caching only (no client-side tracking)

### New: Centralized plugin cache (v1.9.0)
- The plugin now uses a centralized cache wrapper (`includes/cache.php`) which provides `sv_vader_cache_get`, `sv_vader_cache_set`, `sv_vader_cache_delete` and `sv_vader_cache_invalidate_all`.
- Cache keys are namespaced and include an internal `cache_salt` option so the plugin can efficiently invalidate all plugin cache by rotating the salt.
- This replaces direct `get_transient`/`set_transient` calls across the codebase for consistent behaviour and easier invalidation.

### Clear Cache UI
- The administrative "Clear cache" action is available only on the **Performance** page in the plugin admin. Clearing cache uses the centralized invalidation helper (`sv_vader_cache_invalidate_all`) to avoid scattered transient deletions.
- Note: Uninstall still attempts best-effort cleanup of related transient prefixes; rotating `cache_salt` is the recommended approach for quick invalidation.

## Version History

###  1.9.8
- **Fixed:** Fixed an issue where the Leaflet map could fail to load on live/optimized sites due to script handle conflicts with themes or other plugins.
- **Improved:** Renamed Leaflet asset handles to unique, plugin-specific names to prevent collisions and ensure correct dependency resolution.
- **Improved:** Removed forced defer handling for Leaflet/map scripts to avoid broken load order when caching/optimization plugins are active.
- **Improved:** Improved map initialization logic to prevent infinite retry loops and reduce console spam when Leaflet isn’t available.
- **Improved:** Kept Leaflet/map assets conditionally loaded only on pages where the widget/block/shortcode is actually rendered.


### v1.9.7
 - **Experimental:** Tide support added for testing — opt-in feature. Adds support for WorldTides (API key), NOAA (US-only), and a configurable custom endpoint. Shortcode support via `extras="tides"` or `tides="1"`. Admin visibility can be toggled while rolling out to selected users. Responses are cached; configure TTL in Settings.

### 1.9.5
 - **New:** Moon phase support via `extras="moon"` and daily moon information via `extras="moon_daily"`.

### 1.9.4
 - **Fixed:** Wind direction arrow rotation corrected to match compass degrees.

### 1.9.3
 - **New:** Support for wind in knots (`knt`, alias `kn`) across Shortcodes, Block, Widget and WPBakery/VC.
 - **New:** `wind_unit` override in Block inspector, Widget settings and Shortcodes Quick Builder.
 - **Improved:** `metric_knt` preset for metric display with knots.
 - **Fixed:** Wind direction arrow rotation corrected to match compass degrees.
 - **Fixed:** Shortcode `wind_unit` reliably overrides resolved units and renderer emits `data-svv-wind-unit` for debugging.
 - **Fixed:** Alert threshold comparisons now converted into display units to avoid false alerts.
 - **Fixed:** PHP parse error in admin page resolved.
 - **Changed:** Plugin version bumped to 1.9.3; readme stable tag updated.

### 1.9.2
 - **New:** Shortcode/Block/Widget `theme` attribute — `theme="auto|light|dark"` to force UI theme per instance (default `auto`).
- **New:** Quick Builder theme selector in admin Shortcodes page; example shortcode added.
- **Improved:** Renderer emits `data-svv-theme` and `svv-theme-<value>` class for easier CSS targeting.
- **Improved:** Frontend CSS and map styling — darker Leaflet tiles in dark theme and darker alert box styles for better contrast.
- **Changed:** Admin JS updated to include `theme` when generating shortcodes; docs updated across readmes.

### v1.9.0
- **New:** Weather Alerts system with smart recommendations for extreme conditions
- **New:** Storm Warning alert for wind speeds exceeding 24.5 m/s
- **New:** Settings Export & Import feature for easy configuration management
- **New:** Performance Dashboard to track API usage, cache efficiency, and response times
- **New:** Full Dark Mode support for all frontend and admin interfaces
- **New:** 3 Gutenberg Block Patterns (Compact, Detailed, Forecast)
- **New:** Alert toggles for Blocks, Widgets, and Shortcodes
- **Improved:** Full English translation and i18n readiness (English is now the base language)
- **Improved:** Refined alert thresholds based on meteorological standards

### v1.8.6
- **Fixed:** Map not rendering in widgets due to missing Leaflet asset detection
- **Fixed:** Block name mismatch preventing proper asset enqueuing
- **Improved:** Enhanced Leaflet initialization with better timing and error handling

### v1.8.5
- **Maintenance:** Centralized configuration constants for improved maintainability
- **Performance:** Settings page now 6-30x faster with lazy-loaded plugin showcase
- **Fixes:** Memory leaks, WMO code duplication, geocoding cache language support, widget null-safety, API error handling
- **Compliance:** Full GDPR and Consent API audit completed
- **Quality:** Debounce optimization (50% fewer AJAX calls), standardized error handling

### v1.8.3
- Version bump for production release

### v1.8.2
- WordPress naming convention compliance
- Fixed asset paths for Leaflet library

### v1.8.0
- Performance optimizations and plugin showcase
- Added 2 new weather providers (OpenWeatherMap, WeatherAPI.com)
- Added 3 icon themes (Classic, Modern Flat, Modern Gradient)

## WordPress.org changelog

### 2.3.0
- Changed: Spelhubben Weather is now called Lumiri Weather. Multiple sources. One weather experience. The admin menu, page titles, block, widget, pattern category and WPBakery element use the new name, with new icons and banners. The admin pages show "Formerly Spelhubben Weather" during a transition period.
- Kept: The WordPress.org listing, plugin folder, text domain, settings, the `[spelhubben_weather]` shortcode, the block, the widget, block patterns, the `spelhubben` style preset and all hooks are unchanged. No settings are migrated and no content needs to be edited.
- Added: `[lumiri_weather]`, the primary shortcode. The former name `[spelhubben_weather]` remains supported. `style_preset="lumiri"` selects the brand style (stored as `spelhubben`). The block can be found by searching for "Lumiri" or "Spelhubben".
- Changed: Weather providers and the WordPress.org plugin list receive one identifying User-Agent, `Lumiri-Weather/<version>`. The plugin list request no longer includes the site address.
- Security: Exported settings files no longer contain API keys, the custom tide endpoint or the MET Norway contact unless you tick "Include API keys, tokens and contact details" for that export. Importing a file keeps the API keys already saved on the site when the file does not contain them, and never imports the internal cache version. Files exported by earlier versions still import. If you have shared an exported settings file, consider renewing the API keys it contained.
- Security: Import error notices only show fixed messages.
- Fixed: The Norwegian translation of the icon style hint was in Swedish.
- Fixed: The shortcode preview no longer accepts the `[sv_vader]` tag that was removed in 1.8.0.
- Fixed: NOAA tide predictions (experimental) work again. NOAA now requires a tidal datum; the plugin requests MLLW.
- Fixed: MET Norway Nowcast selects the nearest usable sample when closer radar-only steps contain no supported current conditions.
- Improved: Narrow hourly forecasts show a swipe and scroll hint.
- Fixed: In the block editor the weather card was shown in dark colours with the light "Modern" admin colour scheme, the default in WordPress 7.
- Fixed: "Recent updates" on the Performance page showed the wrong age on sites whose timezone is not UTC.
- Improved: Admin pages: notices appear below the page header, icons in buttons are aligned, settings fields fit their content, better text contrast, the shortcode live preview fits its content, and alert thresholds show wind units as m/s, km/h or kn.
- Translations: Swedish and Norwegian Bokmål updated. The product name is no longer translated.

### 2.2.5
- Fixed: SMHI weather data loads again. SMHI retired the forecast API the plugin used (it now returns "not found"), so SMHI contributed no data. The plugin now uses SMHI's current snow1g forecast API; points outside SMHI's area are reported as "No coverage".
- Fixed: The documented shortcode attributes `units`, `temp_unit`, `wind_unit`, `precip_unit` and `date_format` were ignored. They now work, as does `show_moon_daily`.
- Fixed: Daily forecasts use the forecast location's own timezone, so day boundaries are correct outside Sweden.
- Fixed: Classic widgets without their own wind unit now follow the global wind unit setting.
- Fixed: "Clear cache" could switch off FMI, MET Norway Nowcast and the default map on sites whose saved settings were older than those options. Saving the settings page no longer undoes a cache clear.
- Fixed: Possible fatal error when tides were enabled and the place could not be geocoded.
- Fixed: Admin pages were hard to read when the computer used dark mode (headings and field labels matched the background). Admin pages now follow the light WordPress admin colours.
- Fixed: React "unique key" warning from the block's "Show fields" toggles in the editor.
- Fixed: Uninstalling no longer deletes options of other plugins whose names start with `spelhubben_`.
- Improved: Cache statistics are written once per page view instead of on every cached weather lookup, and unknown places or geocoding failures are cached briefly instead of being looked up again on every page view.
- Compatibility: Tested with WordPress 7.2 RC3: block editor (server-side preview, settings panels, patterns), shortcode, classic widget, maps and all admin pages. WordPress Plugin Check reports no findings. No changes were needed for the 7.2 editor component, admin SVG icon, REST API, Interactivity API or jQuery Migrate updates.
- Compatibility: Verified PHP 8.6 (lint, test suites and a WordPress 7.2 bootstrap with all deprecation notices enabled).
- Maintenance: CI also runs on PHP 8.6. New network-free tests for the weather service layer. Development dependency fflate updated to 0.8.3 (build tooling only; not included in the plugin).
- Documentation: Tested up to WordPress 7.2.

### 2.2.0
- Added: Voluntary review link and permanently dismissible admin reminder after 14 days; no tracking or frontend popup.

- Added: Optional sun/moon panel with sunrise, sunset, day length, polar conditions and estimated next main moon phase.
- Added: Conservative hourly forecast insights with an explanatory fallback when reliable data is insufficient.
- Added: Separate Light, Dark, Neutral, Spelhubben and Compact style presets across shortcode, block, widget and admin preview.
- Improved: Existing Mini, Hero, Sidebar, Dashboard and Forecast strip layouts; responsive labelled hourly timeline with keyboard scrolling.
- Added: Weather card, forecast row and astro block patterns; existing patterns retained and available in editor REST requests.
- Fixed: Explicit m/s in current/hourly Open-Meteo data, UTC hourly timestamps and correctly aligned precipitation with new cache schemas; existing moon extras, layouts and hour limits preserved.
- Fixed: Server-rendered map fallback works without map.js, with strict coordinates and readable dark styling.
- Added: Administrator-only map diagnostics with latest status/error, minimal data and rate limits.
- Maintenance: Updated Swedish/Norwegian translations, tests and isolated release builds.

### 2.1.7
- Fixed: The weather widget lost its styling, icon, wind arrow and map on pages where it is placed outside the page content (theme sidebar, widget area or template). Assets are now also loaded at render time, so the widget looks the same on every page.
- Improved: Map scripts load only for instances that show a map, and only the engine that is needed (OpenLayers, Leaflet or both for "auto"). Pages with `map="0"` no longer download any map code.
- Improved: All weather API requests share one HTTP helper with a common 8 second timeout and an identifying User-Agent.
- Improved: When every provider fails, the failure is cached for 2 minutes so page views are not slowed by repeated slow requests.
- Added: "Getting started & requirements" checklist at the top of the settings page (PHP/WordPress version, blocked outgoing requests, enabled providers, missing API keys, Yr contact, default place) and a one-time notice after activation.
- Documentation: Added a Requirements section to the readme.
- Maintenance: Merged duplicated page-content detection. New regression tests cover render-time asset loading, per-engine map loading, the HTTP helper and the setup checklist.
- Translations: New admin strings translated to Swedish.

### 2.1.6
- Compatibility: Verified PHP 7.4 through PHP 8.5. The codebase passes PHP lint and the regression suite on PHP 8.5 with all deprecation notices enabled, and uses no deprecated or removed PHP features.
- Maintenance: CI now lints and runs the regression suite against PHP 7.4, 8.1, 8.2, 8.3, 8.4 and 8.5.
- Maintenance: Regression tests no longer call the PHP 8.5-deprecated ReflectionMethod::setAccessible() on PHP 8.1+.
- Documentation: Added PHP compatibility notes.

### 2.1.5
- Fixed: Incomplete installed language packs no longer leave wind, moon and other translated labels in English when bundled translations are available.
- Fixed: PHP and JavaScript catalogs preserve existing translations and use bundled messages to fill gaps, including after WordPress locale changes.
- Improved: Bundled translations are discovered by locale filename without a Swedish/Norwegian allowlist, supporting new languages and variants such as de_DE_formal.
- Fixed: Weather and location caches now distinguish full WordPress locales so language variants do not share translated results.
- Fixed: API language selection no longer forces non-Nordic languages to English. OpenWeatherMap and WeatherAPI use provider-specific language mappings, with English fallback for unsupported languages.
- Improved: Map fallback messages are translatable on the frontend, in the block editor and in admin previews; Swedish and Norwegian translations are included. Preview script data safely escapes translated text.
- Maintenance: Added translation compatibility checks for PHP/MO/JSON catalogs, custom overrides, locale switching, API languages and cache isolation, plus CI coverage using WordPress 6.8 and the latest release. Fixed Windows path handling in the regression test harness.
- Documentation: Updated the translation template and instructions for compiled catalogs, JavaScript translations, custom file locations and adding new locales.

### 2.1.4
- Security: Custom tide endpoints now require HTTPS and use WordPress's SSRF-safe HTTP client, blocking private and loopback network targets.
- Security: API key fields are masked and opt out of browser credential autofill.
- Security: Hardened generated moon markup output and resolved WordPress Plugin Check security and internationalization findings.
- Compatibility: Verified plugin activation, Gutenberg block insertion in the iframed editor, server-side block rendering, shortcodes, maps, frontend assets, and browser JavaScript with WordPress 7.1 RC2.
- Maintenance: Replaced the deprecated clean-css/glob build chain with esbuild, refreshed the dependency lockfile, and confirmed that npm reports no vulnerabilities or deprecated packages.
- Documentation: Updated the release notes and Tested up to metadata for WordPress 7.1. Obsolete live-demo links are no longer included because the hosted demo is unavailable.

### 2.1.3
- Fixed: Gutenberg blocks can explicitly disable the map even when maps are enabled globally.
- Fixed: Admin menus and settings are no longer registered twice.
- Fixed: Saving the main settings page now preserves alert thresholds and hidden tide provider settings.
- Fixed: Classic widget forms no longer emit PHP warnings for missing alert or daily moon defaults.
- Improved: Translation loading now runs on `init` for WordPress 6.7+ compatibility.
- Improved: Added regression coverage for the WordPress compatibility fixes.

### 2.1.2
- Improved: WordPress 7.0 compatibility by moving the Gutenberg block and legacy block registration to Block API v3.
- Fixed: Block editor previews now load Spelhubben Weather content assets inside the iframed editor.
- Improved: Plugin metadata and asset versions now target WordPress 7.0 while keeping the minimum requirements at WordPress 6.8 and PHP 7.4.

### 2.1.0
- Added: Central provider registry shared by settings, renderer, shortcode/block/widget surfaces, diagnostics and documentation.
- Added: Real MET Norway Nowcast 2.0 current-weather provider with explicit `ok`, `missing_key`, `no_coverage`, `request_failed`, and `no_data` diagnostics.
- Added: Compact hourly forecast via Open-Meteo using `hourly="1"` and `hours="3-24"` (default `24`).
- Changed: Removed the external Leaflet CDN fallback. Map scripts and vendor assets are now local-only.
- Changed: OpenWeatherMap and WeatherAPI are disabled by default on fresh installs until API keys are configured.
- Added: Smart map foundation with OpenLayers, Leaflet legacy mode, static fallback, `map_engine`, and map diagnostics in Performance.
- Improved: Shortcode, Gutenberg block and widget parity for hourly forecast, tides, presets and map engine attributes.
- Fixed: Admin settings layout no longer overlaps on wider forms, and bundled textdomain/script translations load consistently from `/languages`.
- Improved: Hourly forecast time labels now use a locale-aware compact format, e.g. `13:00` for Swedish/Norwegian sites and `1:00 PM` for US English.
- Improved: CI now separates PHP lint, regression tests, asset-sync checks and release checks.

### 2.0.4
- Added: Admin settings for OpenWeatherMap and WeatherAPI keys, and runtime calls now send the correct key/query parameters.
- Fixed: Provider docs, settings text, and shortcode guidance now match the actual 7-provider matrix and API-key requirements.
- Fixed: `map_height` is clamped in the renderer too, so shortcode/block/widget overrides consistently honor the documented 120px minimum.
- Fixed: Shortcodes admin/provider docs were unified and the Quick Builder now uses the same provider list as the shortcode reference.
- Fixed: Shortcodes admin layout was rebalanced so the examples column stays readable and the Quick Builder wraps more cleanly.
- Improved: Provider order is normalized in cache keys for better cache hit rates.
- Improved: Added reproducible asset-build and release-check scripts; refreshed `assets/map.min.js` and added `assets/style.min.css`.
- Improved: Privacy/consent documentation clarified for optional Leaflet/OpenStreetMap map fallback behavior.

### 2.0.3
- Fixed: Added default `units` and `yr_contact` options to remove undefined index notices on new installs.
- Fixed: Widget now initializes options before render so `wind_unit` fallback is safe and notice-free.
- Fixed: Admin attribution checker now uses the localized AJAX nonce (no more `nonce is not defined` error).
- Fixed: Rebuilt `assets/map.min.js` from the source to eliminate the stray syntax error and keep parity with `map.js`.

### 2.0.2
- Urgent Fix: Ensure `assets/vendor` is included in distribution packages (adjusted `.distignore` rules). This prevents missing Leaflet vendor files after packaging/deploy.
- Fixed: Plugin version constant and admin asset versioning made consistent with the release.
- Documentation: Updated packaging notes and deploy recommendations.

### 2.0.1
- Fixed: Minor asset/enqueue edge-case causing Leaflet/map to fail loading on some paginated or special views where `$post` is not available.
- Fixed: Plugin version constant and admin asset versioning updated to reflect release `2.0.1`.
- Improved: Documentation updates and metadata cleaned up for the new release.

## Older WordPress.org changelog

### 2.0.0
* FIX: Leaflet map now loads correctly on paginated, archive and guest pages where the global `$post` may be unavailable. Asset loader now scans the main query for shortcodes/blocks and enqueues Leaflet assets accordingly.
* CHANGE: Bumped version to 2.0.0.

### 1.9.9
* FIX: Leaflet/map is now displayed correctly even for guests and special pages where $post is not set (fallback to get_queried_object()).

### 1.9.8
- **Fixed:** Fixed an issue where the Leaflet map could fail to load on live/optimized sites due to script handle conflicts with themes or other plugins.
- **Improved:** Renamed Leaflet asset handles to unique, plugin-specific names to prevent collisions and ensure correct dependency resolution.
- **Improved:** Removed forced defer handling for Leaflet/map scripts to avoid broken load order when caching/optimization plugins are active.
- **Improved:** Improved map initialization logic to prevent infinite retry loops and reduce console spam when Leaflet isn’t available.
- **Improved:** Kept Leaflet/map assets conditionally loaded only on pages where the widget/block/shortcode is actually rendered.

### 1.9.7
- **Experimental:** Tide support added for testing — opt-in feature. Adds support for WorldTides (API key), NOAA (US-only), and a configurable custom endpoint. Shortcode support via `extras="tides"` or `tides="1"`. Admin visibility can be toggled while rolling out to selected users. Responses are cached; configure TTL in Settings.

### 1.9.5
- **New:** Moon phase support via `extras="moon"` and daily moon information via `extras="moon_daily"`.

### 1.9.4
- **Fixed:** Wind direction cardinal calculation and arrow rotation; ensured text-domain i18n call fixed for VC integration; asset sanitization workaround for wind arrow rotation (data-deg + frontend JS).

### 1.9.3
- **New:** `wind_unit` override in Block inspector, Widget settings and Shortcodes Quick Builder.
- **Improved:** `metric_knt` preset for metric display with knots.
- **Fixed:** Wind direction arrow rotation corrected to match compass degrees.
- **Fixed:** Shortcode `wind_unit` reliably overrides resolved units and renderer emits `data-svv-wind-unit` for debugging.
- **Fixed:** Alert threshold comparisons now converted into display units to avoid false alerts.
- **Fixed:** PHP parse error in admin page resolved.
- **Changed:** Plugin version bumped to 1.9.3; readme stable tag updated.
### 1.9.2
- **New:** Shortcode/Block/Widget `theme` attribute — `theme="auto|light|dark"` to force UI theme per instance (default `auto`).
- **New:** Quick Builder theme selector in admin Shortcodes page; example shortcode added.
- **Improved:** Renderer emits `data-svv-theme` and `svv-theme-<value>` class for easier CSS targeting.
- **Improved:** Frontend CSS and map styling — darker Leaflet tiles in dark theme and darker alert box styles for better contrast.
- **Changed:** Admin JS updated to include `theme` when generating shortcodes; docs updated across readmes.

### 1.9.0
- **New:** Weather Alerts system with smart recommendations for extreme conditions
- **New:** Storm Warning alert for wind speeds exceeding 24.5 m/s
- **New:** Settings Export & Import feature for easy configuration management
- **New:** Performance Dashboard to track API usage, cache efficiency, and response times
- **New:** Full Dark Mode support for all frontend and admin interfaces
- **New:** 3 Gutenberg Block Patterns (Compact, Detailed, Forecast)
- **New:** Alert toggles for Blocks, Widgets, and Shortcodes
- **New:** Wind direction display (`wind_dir`) — rotated arrow + cardinal labels (optional via `show=wind_dir`)
- **New:** Shortcode Quick Builder in admin **Shortcodes** page with selectable options, one-click copy and live preview
 - **New:** Rotating Tips panel on the Settings page with contextual admin tips (Shortcodes, Alerts, Performance)
 - **New:** Compact action buttons in the Tips panel for quick access to Shortcodes, Alerts and Performance
 - **New:** "Reset to defaults" button on the Settings page (nonce-protected) to restore plugin defaults
 - **Improved:** Tips text is translation-ready, rotates more slowly for readability (15s), and uses `aria-live` for accessibility
- **Improved:** `animate` attribute parsing is more tolerant (accepts `1`, `true`, `yes`, `on`)
- **Improved:** Full English translation and i18n readiness (English is now the base language)
- **Improved:** Refined alert thresholds based on meteorological standards

### 1.8.6
- **Fixed:** Map not rendering in widgets due to missing Leaflet asset detection
- **Fixed:** Block name mismatch (`spelhubben/weather` → `spelhubben-weather/spelhubben-weather`) preventing proper asset enqueuing
- **Improved:** Enhanced Leaflet initialization with better timing and error handling in `map.js`
- **Improved:** Added widget detection in asset loading logic using `is_active_widget()`
- **Improved:** Added fallback height (`height: 240px;`) to `.svv-map` CSS class for better Leaflet container sizing
- **Improved:** Better error reporting and retry logic in map initialization with Leaflet availability checks

### 1.8.5
- **Performance:** Conditional Leaflet asset loading — only loads when shortcode or Gutenberg block is present on the page.
- **Fix:** Added `.htaccess` files to prevent WordPress rewrite rules from interfering with static assets.
- **Fix:** Ensure correct MIME types for CSS and JS files to prevent browser strict MIME checking warnings.
- **UX:** Eliminates unnecessary 404 errors on pages without weather widget.

### 1.8.4
- **Maintenance:** Added centralized configuration constants file (`includes/constants.php`) for improved code maintainability and reduced magic numbers.
- **Performance:** Settings page now loads 6-30x faster with lazy-loaded WP.org plugin showcase via AJAX.
- **Fix:** Fixed memory leaks from uncleanup event listeners in admin interface with proper cleanup handlers.
- **Fix:** Fixed WMO weather code duplication—fog (codes 45, 48) now displays correctly instead of showing cloud icon.
- **Fix:** Fixed geocoding cache to include API language, ensuring proper locale-specific results for multi-language sites.
- **Fix:** Fixed widget null-safety with null-coalesce operators to prevent PHP Notices.
- **Fix:** Standardized API error handling with consistent response validation across all providers.
- **Fix:** Fixed syntax error in WP.org plugin showcase API call (missing closing parenthesis).
- **Compliance:** Verified full WordPress Consent API and GDPR compliance—no cookies, no tracking, no personal data collection.
- **Code Quality:** Debounce timeout optimized (400ms → 600ms) reducing AJAX traffic by 50% during live preview.
- **Documentation:** Comprehensive audit and testing guides included for developers.

### 1.8.3
- Version bump for production release.

### 1.8.2
- **Fix:** WordPress naming convention compliance – all global functions and variables now use proper `sv_vader_` prefix.
- **Fix:** Corrected asset paths for Leaflet library (vendor directory structure).
- **Tech:** Code review and standards compliance (no breaking changes).
- Tested up to: WordPress 6.9

### 1.8.1
- **New:** 3 selectable icon themes: **Classic**, **Modern Flat**, and **Modern Gradient** (set in Settings → Icon style).
- **Performance:** Optimized icon rendering with static variable caching for icon style preference (reduces repeated `sv_vader_get_options()` calls).
- **Tech:** Added private helper method `build_icon_url()` to centralize icon URL logic and improve maintainability.
- All icon themes include: sun, partly-cloudy, cloud, fog, rain, sleet, snow, thunderstorm (8 distinct weather conditions per theme).
- Updated README and readme.txt with icon theme documentation and admin settings guide.

### 1.8.0
- **BREAKING CHANGE:** Removed legacy `[sv_vader …]` shortcode. Use `[spelhubben_weather …]` exclusively.
- **New Providers:** Added **Open-Weathermap** and **Weatherapi.com** for better global coverage (6 total providers).
- **New Feature:** `comparison="1"` attribute shows all providers' data side-by-side for easy comparison and debugging.
- **Performance:** Fixed memory leak in map.js (persistent MutationObserver, proper ResizeObserver cleanup).
- **Performance:** Added 7-day transient caching for geocoding lookups to reduce external API calls.
- **Performance:** CSS containment (`contain: layout style paint`) optimizes rendering on pages with multiple weather cards.
- **Caching:** Improved debounce function to prevent race conditions during window resizes.
- **Security:** Fixed unsafe XML parsing in FMI provider (now uses `LIBXML_NOCDATA` flag with proper error handling).
- **Feature:** New **plugin showcase** on settings page displaying other Spelhubben plugins (grid layout, auto-fetches from WordPress.org).
- **UX:** Plugin showcase auto-excludes Spelhubben Weather itself to avoid redundancy.
- Tested up to: WordPress 6.8+

### 1.7.5
- Tested up to: 6.9
- New: **FMI (Finnish Meteorological Institute)** as a free, optional provider (t2m, ws_10min, r_1h, n_man via WFS). Toggle in **Settings → Providers** and via `providers="…"` in block/shortcode/widget.
- Shortcodes/Blocks: `providers` now accepts `fmi`.
- Docs: Updated examples and FAQ to include FMI.

### 1.7.0
- New: **Shortcodes** admin page with searchable examples, one-click copy & **copy all**.
- New: **Live preview** inside WP-admin (sandboxed iframe) that renders shortcodes and loads front assets (Leaflet, widget CSS/JS).
- New: **Units & format** settings (preset + overrides: temp/wind/precip units, `date_format`).
- New: **Clear cache** button (transients) on settings page.
- New: **Translations included:** Swedish (sv_SE), Norwegian (nb_NO), English (en_US).
- UX: Unified light card design across admin pages.
- Tech: Robust admin enqueue with cache-busting via `filemtime`.
- i18n: All admin strings localized (including JS: expand/collapse, statuses).
- Docs: Marked legacy shortcode as **deprecated – will be removed soon**.

### 1.6.2
- Minor fixes and readme updates.

### 1.6.1
- Version bump for WordPress.org sync. No functional changes.

## WordPress.org upgrade notices

### 2.3.0
Spelhubben Weather is now Lumiri Weather. Same plugin and same settings. Security: settings exports no longer include API keys by default. Clear page caches after updating.
### 2.2.5
Maintenance release: restores SMHI weather data, makes the documented unit/format shortcode attributes work, fixes daily forecast dates outside Sweden and admin readability in dark mode. Tested with WordPress 7.2 and PHP 8.6. Clear page caches after updating.
### 2.2.0
Adds optional sun/moon panels, forecast insights, styles and block patterns. Improves hourly forecasts and map fallback/diagnostics. Existing defaults remain unchanged. Clear page caches after updating.

### 2.1.7
Fixes missing styling and map for weather shown in sidebars/widget areas on pages other than the one with the shortcode, loads map scripts only when needed, and adds a getting-started checklist. Clear any page cache after updating.

### 2.1.6
PHP compatibility release verified on PHP 8.5. Keep your server's PHP updated to the latest patched release.

### 2.1.5
Fixes incomplete translations and language-variant caching. Adds support for new translation locales and translatable map messages. Clear any page cache after updating.

### 1.9.5
Added moon phase support via `extras="moon"` and daily moon information via `extras="moon_daily"`.

### 1.8.5
Performance optimization release with conditional asset loading. Fixes 404 errors and MIME type warnings for Leaflet on non-weather pages. Recommended for all users.

### 1.8.4
Maintenance release with centralized configuration constants and performance optimizations. Recommended for all users.

### 1.8.0
**BREAKING CHANGE:** Legacy `[sv_vader …]` shortcode has been removed. Please migrate all shortcodes to use `[spelhubben_weather …]` format. Performance update with security fixes, geocoding caching, and new plugin showcase feature. Strongly recommended.

### 1.7.5
Adds **FMI** as an optional free provider. Enable it under **Settings → Spelhubben Weather → Providers**, or pass `providers="smhi,yr,openmeteo,fmi"` in blocks/shortcodes/widgets.

### 1.7.0
Admin UX overhaul: new Shortcodes page with live preview, units/format settings, and cache clear. Legacy [sv_vader] is deprecated—please migrate to [spelhubben_weather].
