<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="Docs/brand/lumiri-weather-logo-dark.png">
    <img src="Docs/brand/lumiri-weather-logo-light.png" alt="Lumiri Weather" width="320">
  </picture>
</p>

# Lumiri Weather

Add current conditions, forecasts and maps to WordPress. Use the Lumiri Weather block in a post or template, the classic widget in a sidebar, or a shortcode wherever it fits your content.

Lumiri Weather was formerly Spelhubben Weather. Updates continue through the existing WordPress.org listing. Existing blocks, widgets and `[spelhubben_weather]` shortcodes continue working. [WordPress.org listing](https://wordpress.org/plugins/spelhubben-weather/) · [Rename and compatibility notes](Docs/rebranding-lumiri-weather.md)

![Detailed weather card with current conditions and forecasts](.wordpress-org/screenshot-1.png)

## What you can build

- Show local conditions alongside an article or place a compact forecast in a sidebar.
- Add a map and a daily outlook to a destination guide.
- Build a dashboard for several locations or compare available providers side by side.

Five providers work without an API key: Open-Meteo, SMHI, Yr (MET Norway), MET Norway Nowcast and FMI. Availability varies by location. OpenWeatherMap and WeatherAPI.com are optional and require their own keys.

## Get started

Install and activate the plugin in WordPress 6.8 or later with PHP 7.4 or later. Open **Lumiri Weather → Settings**, choose a default location, then add a block or widget. For a shortcode, start with `[lumiri_weather]` or use the preview in **Lumiri Weather → Shortcodes**.

| Resource | What it covers |
| --- | --- |
| [WordPress.org readme](readme.txt) | Installation, features, privacy and common questions |
| [User FAQ](Docs/FAQ.md) and [configuration reference](Docs/USER-REFERENCE.md) | Shortcode attributes, display options and troubleshooting |
| [Screenshot gallery](Docs/SCREENSHOTS.md) | All 13 screenshots, including the block editor, mobile forecast and dark theme |
| [External services and data use](Docs/CONSENT_API_AUDIT.md) | Weather services, maps and caching |
| [Release history](Docs/CHANGELOG.md) and [roadmap](Docs/ROADMAP.md) | Past releases and planned work |

## Develop and contribute

Install the Node dependencies with `npm ci`, then build the frontend assets with `npm run build:assets`. Run the PHP suite with `php tests/run.php`, the map checks with `node tests/map_runtime_test.js`, and the release check with `npm run check:release`. The [development guide](Docs/DEVELOPMENT.md) covers generated assets, translations and browser checks.

Report issues or propose changes through [GitHub Issues](https://github.com/K3NT4/lumiri-weather/issues). For bug reports, include the plugin, WordPress and PHP versions, the affected block or shortcode, and the expected and observed behavior. Submit fixes through pull requests with the checks relevant to the change. Translations are welcome on [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/spelhubben-weather/).

The plugin is licensed under [GPLv3 or later](LICENSE). See [third-party notices](licenses/THIRDPARTY.txt) for bundled libraries. Provider and project names belong to their respective owners.
