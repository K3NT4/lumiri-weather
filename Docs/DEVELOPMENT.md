# Development guide

## Development
- **Minimum Requirements:** PHP 7.4+, WordPress 6.8+
- **PHP Compatibility:** Supports PHP 7.4 through PHP 8.6. The full codebase passes PHP lint and the test suites on PHP 8.6 with all deprecation notices enabled, and it uses no deprecated or removed PHP features. Updating to the latest patched PHP release is recommended.
- **Tested Up To:** WordPress 7.2
- **Text Domain:** `spelhubben-weather`
- **Translations:** English (base), Swedish (sv_SE), Norwegian Bokmål (nb_NO)

### Before Release
1. Run the **Plugin Check** plugin (wordpress.org/plugins/plugin-check/)
2. Ensure `/readme.txt` "Stable tag" matches main file's `Version` header
3. Run `npm install` once locally, then `npm run build:assets` to refresh `assets/openlayers.js`, `assets/openlayers.css`, `assets/map.min.js`, and `assets/style.min.css`
4. Update the current changelog in `readme.txt` and preserve prior entries in [Release history](CHANGELOG.md).

### Asset Build
Source assets live in `assets/openlayers-entry.js`, `assets/map.js` and `assets/style.css`.

Use:
```bash
npm install
npm run build:assets
```

This regenerates:
- `assets/openlayers.js`
- `assets/openlayers.css`
- `assets/map.min.js`
- `assets/style.min.css`

### Regression Checks
Use:
```bash
php tests/regression_test.php
npm run check:release
```

The PHP check covers key renderer/provider regressions, and the release check rebuilds minified assets and verifies they are still in sync with committed files.

### Translation Updates
Generate POT after string changes:
```bash
wp i18n make-pot . languages/spelhubben-weather.pot --slug=spelhubben-weather
```

Keep the bundled `.po`, `.mo`, `.l10n.php`, and block editor JSON files in `/languages` synchronized before release.

New locales are discovered by filename; there is no UI language allowlist. Installed PHP/JSON translations take precedence, with bundled messages filling gaps for the same locale. See [translation instructions](#translation-file-workflow) for file locations, compiled formats and custom overrides. External API descriptions follow each provider's supported languages; cached weather is separated by the full WordPress locale.

Run the translation compatibility checks with an installed WordPress source tree (no database or API keys needed):
```bash
php tests/i18n_test.php /path/to/wordpress/wp-includes/l10n
```
CI runs this against WordPress 6.8 and the latest release, checking new locales, overrides, PHP/MO/JSON catalogs, language switching and cache isolation.

Translations are available on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/spelhubben-weather/)

## Local Map Engines & Vendor Assets

WordPress.org disallows loading CSS/JS from third-party CDNs. The plugin therefore ships all map runtime assets locally. OpenLayers is the preferred smart map engine, Leaflet remains available as a legacy engine, and the frontend shows a static fallback with coordinates and an OpenStreetMap link if interactive scripts are blocked.

**Folder structure**
```
assets/
  openlayers.css
  openlayers.js
  openlayers-entry.js
  map.js
  map.min.js
  vendor/
    leaflet/
      leaflet.css
      leaflet.js
      images/
        marker-icon.png
        marker-icon-2x.png
        marker-shadow.png
```

**Runtime policy**

The location fallback is rendered by PHP before JavaScript runs. It remains usable when `map.js` or an engine is unavailable, delayed or blocked, and in Static mode. Valid coordinates (including zero) show a location label, coordinates, status and OpenStreetMap link. Missing, nonnumeric or out-of-range coordinates show an explanatory message without an invalid map link. Interactive startup replaces the fallback; Auto can recover from an OpenLayers startup failure using Leaflet. The block editor makes both local engines available so per-block engine choices can be previewed independently of the global default.

Performance → Map diagnostics distinguishes the configured default engine from the latest browser-reported engine, including instance overrides. It also shows the latest status and latest error separately with UTC timestamps. Reports are collected **only during logged-in administrator frontend visits** using a capability- and nonce-protected AJAX endpoint; guests do not report. Stored data is limited to fixed status code, requested engine, active engine and server timestamp, expires after seven days, and excludes IP addresses, location names, coordinates, page URLs and exception text. Identical reports are limited to once per minute across the site and once per page visit in the browser, with at most 12 reports per page visit.

An independent administrator-only helper observes visible maps that have not reported startup after 15 seconds, even if `map.js` does not run. Delayed scripts can still start later. If the helper or all JavaScript is also blocked, no report is possible, but the HTML fallback remains available. Reports are observations from an administrator visit, not live site-wide monitoring or proof of tile/network availability. Cache/optimization rules, unavailable files or script errors are possible causes; diagnostics cannot identify the exact blocking theme or plugin.

- `map_engine="auto"` uses OpenLayers first, then Leaflet legacy, then static fallback.
- `map_engine="openlayers"` forces OpenLayers.
- `map_engine="leaflet"` forces legacy Leaflet.
- `map_engine="static"` disables the interactive engine and shows the fallback view.
- No map JavaScript or CSS is loaded from `unpkg`, jsDelivr, or other third-party CDNs.

## Translation file workflow

English (`en_US`) is the source language. The plugin is **fully translatable** and includes built-in translations for **Swedish (sv_SE)** and **Norwegian Bokmål (nb_NO)**.

### Contributing translations

**Option 1: Contribute to translate.wordpress.org (recommended)**
- Visit [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/spelhubben-weather/)
- Select your language and add translations via the browser interface
- Your translations will automatically be included in future releases

**Option 2: Local translation files**
If you need to add or modify translations locally:

1. **Generate or update the POT file** (translation template):
   ```
   wp i18n make-pot . languages/spelhubben-weather.pot --slug=spelhubben-weather
   ```

2. **Create a PO file for your language** (e.g., `spelhubben-weather-de_DE.po`):
   - Copy the `.pot` file and rename to match your locale (e.g., `de_DE`)
   - Use a translation tool like [Poedit](https://poedit.net/) or a text editor
   - Translate all strings in the PO file
   - Save the file as `spelhubben-weather-de_DE.po`

3. **Generate the MO file** (compiled binary format):
   ```
   msgfmt spelhubben-weather-de_DE.po -o spelhubben-weather-de_DE.mo
   ```

4. **Install compiled translations**:
   - For a site language pack, use `wp-content/languages/plugins/spelhubben-weather-de_DE.mo` (replace `de_DE` with the exact WordPress locale). WordPress language-pack updates can replace files here; use a translation tool's protected custom location and loading integration for site-specific overrides.
   - For translations distributed with this plugin, use its `/languages/` directory. Any locale is supported without a code change, including variants such as `de_DE_formal`. Plugin updates replace this directory.
   - `.po` files are editable sources; WordPress reads `.mo` or `.l10n.php`. If both compiled formats exist, regenerate both because WordPress normally prefers `.l10n.php`.
   - Generate PHP catalogs with `wp i18n make-php languages` and block editor JSON with `wp i18n make-json languages --no-purge`. Keep the generated JSON filenames: their hash identifies the source script.
   - Installed translations take precedence; bundled catalogs fill missing PHP and JavaScript messages for the same locale. Missing translations fall back to the original English text.

5. **Activate your translation**:
   - Change your WordPress language to match the locale code (Settings → General → Site Language)
   - The plugin will automatically load the translated strings
   - Frontend output follows the site's active language; admin follows the user's WordPress language. Multilingual tools must set the WordPress locale, not just the page's HTML `lang` attribute.
   - Weather descriptions supplied by external APIs depend on that provider's supported languages. Plugin labels and WMO descriptions use your WordPress translation. Weather caches are separated by the full locale.

**Translation file structure**:
```
languages/
  spelhubben-weather.pot          (template for all translations)
  spelhubben-weather-sv_SE.po    (Swedish source text)
  spelhubben-weather-sv_SE.mo    (Swedish compiled)
  spelhubben-weather-sv_SE.l10n.php
  spelhubben-weather-nb_NO.po    (Norwegian source text)
  spelhubben-weather-nb_NO.mo    (Norwegian compiled)
  spelhubben-weather-nb_NO.l10n.php
```

**What gets translated**:
- All frontend strings (shortcode output, widget labels, weather descriptions, WMO codes)
- Admin settings and UI labels
- JavaScript strings (expand/collapse, status messages)
- Error messages and notices

**Best practices**:
- Use context clues in the POT file (`msgctxt`) to distinguish similar phrases
- Test your translation in WordPress to ensure formatting and plurals work correctly
- Check that translated UI aligns properly in your language (RTL vs LTR)

## Browser checks

Map regression checks (no WordPress installation or network access required):

```bash
php tests/regression_test.php
php tests/map_diagnostics_test.php
node tests/map_runtime_test.js
```

Before release, also test shortcode, block and widget output in a WordPress browser session: block `map.js`, block each engine separately, select each engine mode, check light/dark themes, and verify Performance diagnostics during an administrator visit. Repeat as a guest to confirm fallback rendering without diagnostic requests.

## Historical implementation notes

### Configuration & Maintainability (v1.8.4)

### Centralized Constants
All magic numbers are now defined in `includes/constants.php`:
- API timeouts for each provider
- Cache durations for different data types
- Map and display configuration values
- Plugin showcase settings
- Admin interface debounce values

This makes the plugin easier to maintain and adjust without modifying provider functions.

### Code Quality
- Standardized API error handling across all weather providers
- Fixed WMO weather code duplication (fog icons now display correctly)
- Improved widget null-safety with null-coalesce operators
- Fixed geocoding cache to include language for locale-specific results
