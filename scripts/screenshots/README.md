# WordPress.org screenshots

Capture Lumiri Weather from a disposable WordPress site using Playwright. The demo theme, capture tools and overview are excluded from the plugin zip.

## Requirements

- A separate WordPress test site, such as LocalWP, with the candidate installed as `wp-content/plugins/spelhubben-weather`.
- WP-CLI for that site, Node.js 20+, Python 3 with Pillow 10.1+, and outgoing HTTPS for live weather data and OpenStreetMap tiles.

## Generate and review

```sh
cd scripts/screenshots
npm ci
npx playwright install chromium

./setup-demo.sh "/path/to/wp-cli-for-the-test-site"
SITE=http://lumiri-clean-install.local CREDENTIALS=/path/to/credentials.txt node capture.mjs
python3 optimize.py
python3 overview.py
python3 optimize.py --install
```

`setup-demo.sh` activates the local Lumiri Weather Demo theme, sets up the example pages and clears cached weather on the test site. It also sets the site and admin display names, defaults, providers and timezone. Run it only on a disposable site.

`CREDENTIALS` points to a file outside the repository with `User: …` and `Password: …` lines. Alternatively pass `WP_USER` and `WP_PASS`. Set `ONLY=forecast,map` to retake individual images. Review the full batch and `output/console.txt` before using `--install`. That flag copies the candidate images to the local `.wordpress-org/` directory.

The capture script checks mobile touch and keyboard scrolling, page width, all five comparison rows, the generated Lumiri shortcode and preset, and known secret fields before capture. Weather varies between captures. The provider comparison reports availability and retains the actual status for any unavailable provider. If Kiruna does not currently cross a threshold, select a location with a live threshold alert on the demo Alerts page and capture it again. Keep the provider key fields empty. The demo uses the plugin’s public WordPress.org URL as the MET Norway contact. For public screenshots, use the public release candidate.

## Images

| # | Capture ID | What it shows |
|---|---|---|
| 1 | `forecast` | Stockholm in the Lumiri preset, with current conditions, astronomy, insights and hourly and daily forecasts |
| 2 | `map` | Gothenburg map with visible source attribution and five-day forecast |
| 3 | `sidebar` | Inline and compact cards in the article, with Sidebar and Compact blocks alongside |
| 4 | `alerts-front` | Threshold alert from live conditions |
| 5 | `compare` | Five providers side by side |
| 6 | `mobile` | Oslo, with a scrollable hourly forecast and a three-day forecast at a 390 px viewport and 2× pixel density |
| 7 | `block-editor` | Selected block and settings sidebar |
| 8 | `shortcodes` | Quick Builder generating `[lumiri_weather]` with live preview |
| 9 | `settings` | Getting Started and settings controls |
| 10 | `providers` | Provider switches, empty key fields and MET Norway contact |
| 11 | `alerts-admin` | Plugin thresholds and example messages |
| 12 | `performance` | Cache statistics, providers and map diagnostics |
| 13 | `dark` | Bergen in the dark theme with the Lumiri preset |

Keep this order in the `readme.txt` screenshot captions. `overview.py` creates `output/overview.png` from the individual captures for review.
