# WordPress.org screenshots

Reproducible screenshots of Lumiri Weather taken from a real WordPress site with
[Playwright](https://playwright.dev/). Nothing here is shipped in the plugin zip (`scripts/`
is in `.distignore`).

| File | Purpose |
|---|---|
| `setup-demo.sh` | Prepares a **disposable** test site: English, Twenty Twenty-Five, Europe/Stockholm, no other active plugins, no API keys, demo pages |
| `capture.mjs` | Logs in, opens the pages and saves `output/screenshot-1.png` … `-12.png`; fails if a weather card is empty or the browser reports an error |
| `optimize.py` | Lossless PNG optimisation; `--install` copies the result to `.wordpress-org/` |

## Requirements

- A separate WordPress test site (for example LocalWP) with the release candidate installed
  as `wp-content/plugins/spelhubben-weather`. Never run `setup-demo.sh` on a real site.
- WP-CLI for that site, Node.js 20 or newer, Python 3 with Pillow, outgoing HTTPS (weather
  providers and OpenStreetMap tiles).

## Steps

```sh
cd scripts/screenshots
npm ci
npx playwright install chromium

./setup-demo.sh "/path/to/wp-cli-for-the-test-site"
SITE=http://lumiri-clean-install.local CREDENTIALS=/path/to/credentials.txt node capture.mjs
# or: WP_USER=… WP_PASS=… node capture.mjs ; ONLY=forecast,map captures a subset

cd ../..
python3 scripts/screenshots/optimize.py            # check output/ first
python3 scripts/screenshots/optimize.py --install  # then copy to .wordpress-org/
```

`CREDENTIALS` is a text file with `User: …` and `Password: …` lines. Keep it outside the
repository.

## What each screenshot shows

| # | Page | Content |
|---|---|---|
| 1 | `/forecast/` | Detailed card: current weather, sun and moon, insights, hourly and daily forecast (Stockholm). Shown at 90 % zoom so the card fits 1080 px |
| 2 | `/map/` | Interactive OpenLayers map and five-day forecast (Gothenburg) |
| 3 | `/sidebar/` | The block in a sidebar column: Sidebar preset and Compact layout |
| 4 | `/alerts/` | Automatic alert from live data (Kiruna; the alert depends on the weather that day) |
| 5 | `/compare/` | Provider comparison (Haparanda, covered by all five free providers) |
| 6 | `/mobile/` | Phone, 390×844 at 2× (780×1688) |
| 7 | Block editor | The block selected, settings sidebar open |
| 8 | Shortcodes | Quick builder and live preview |
| 9 | Settings | Brand header, setup checklist, import/export |
| 10 | Settings | Providers, API key fields (empty), MET Norway contact |
| 11 | Alerts | Thresholds and example messages |
| 12 | Performance | Cache statistics, providers and map diagnostics |

Desktop screenshots are 1920×1080. Front-end pages are captured logged out (no admin bar).

## Notes

- Live data changes every run. Check `output/` before installing: the alert in #4 only
  appears when Kiruna is below the freezing threshold, so pick another cold place in
  `setup-demo.sh` if needed.
- MET Norway rejects `example.com` contact details (HTTP 403), so the demo uses the plugin's
  WordPress.org page as the contact URL. No API keys, e-mail addresses or tokens are used.
- Keep captions in `readme.txt` (== Screenshots ==) in the same order as the files.
- WordPress.org publishes `.wordpress-org/` with the release deploy, or with the manual
  "Update WordPress.org assets" workflow.
