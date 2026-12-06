# Lumiri Weather – Roadmap

*Lumiri Weather, formerly Spelhubben Weather. Multiple sources. One weather experience.*

This file mirrors the GitHub Project **Lumiri Weather – Roadmap**
(<https://github.com/users/K3NT4/projects/2>) and the repository's issues and milestones.
The project board is the working copy; this file records the reasoning, priorities and
acceptance criteria so they are reviewed with the code.

Last reviewed: 2026-12-06, against branch `chore/rebrand-lumiri-weather` (2.3.0) and the
project board (read with the GitHub CLI). Board statuses: Done, In Progress, Next, Todo,
Later / Under consideration; the "Target version" field is now filled for planned work.

## Version planning change (2.3.0 → 2.4.0)

2.3.0 was planned as a feature release (issues #34, #35, #36 and the follow-ups in #41).
On 2026-12-06 the product was renamed to Lumiri Weather and the rename was assigned version
**2.3.0**, because it changes the visible name, adds the `[lumiri_weather]` and
`style_preset="lumiri"` aliases, and should reach sites as a release of its own, without
feature changes that would make problems harder to attribute.

The work planned for 2.3.0 therefore moves to **2.4.0** unchanged. Nothing was dropped. The
issue titles keep their history in the issue timeline; only the version prefix and milestone
change.

## Status

### Released

| Version | Content | Issues |
|---|---|---|
| 1.9.x | Theme option, moon phases, tides (experimental) | #2, #4, #5, #8 |
| 2.1 | Provider registry, MET Norway Nowcast, provider diagnostics, compact hourly forecast, tides across interfaces, no external Leaflet CDN, CI | #14–#20 |
| 2.2.0 | Smart map engine (OpenLayers), static fallback, map diagnostics, map engine setting, astro panel, hourly timeline, insights, layout presets and preset API, block patterns, style presets | #21–#30, PR #31 |
| 2.2.5 | Maintenance: SMHI snow1g API, shortcode attributes, timezone, cache fixes, WordPress 7.2 and PHP 8.6 | #32 |

All of the above were checked against the code on 2.2.5: each feature is present and covered
by `tests/` (regression, astro, insights, presets, map diagnostics, map runtime, maintenance).

### 2.3.0 – Rename to Lumiri Weather (this branch, not released)

Done on `chore/rebrand-lumiri-weather`, see [rebranding-lumiri-weather.md](rebranding-lumiri-weather.md).

- [x] New public name, author, admin header, block/widget/pattern names, readme and docs
- [x] New graphics: WordPress.org banners and icons, admin icon, README logo (light/dark), GitHub social preview file
- [x] Backward compatibility: slug, text domain, block, shortcode, options, hooks unchanged; aliases `[lumiri_weather]`, `style_preset="lumiri"`, block keywords
- [x] Swedish and Norwegian catalogs updated
- [x] One User-Agent for all requests (from #41)
- [x] Shortcode preview no longer accepts `[sv_vader]` (from #41)
- [x] WordPress.org publishing only from release tags; manual asset update guarded
- [x] `tests/rebrand_test.php`
- [x] GitHub: repository renamed to `K3NT4/lumiri-weather`, description, homepage, topics, project title, milestones, issue #42
- [ ] GitHub social preview (web UI only)

- [x] Manual tests on LocalWP: upgrade from 2.2.5, fresh install, Plugin Check, logs (results in the rebranding document, section 3.1)
- [x] New WordPress.org screenshots (see "2.3.0: screenshots" below) and minor admin polish

Not part of the 2.3.0 release: a redesign of the admin interface (see "Later: admin interface
modernization").

Acceptance: all CI jobs green; upgrade from 2.2.5 keeps the plugin active and all settings;
pages with the block, `[spelhubben_weather]` and the widget render unchanged; no
"unsupported block" in the editor; WordPress.org listing still at `spelhubben-weather`.

### 2.3.0: screenshots (done)

First planned for after 2.3.0 (low priority); done during the 2.3.0 LocalWP tests instead.

- 12 screenshots in `.wordpress-org/` from the "Lumiri Weather – Clean Install" LocalWP site
  running the 2.3.0 release candidate with live weather data: front end (detailed card, map,
  sidebar, alert, provider comparison, phone), block editor, shortcode builder, settings,
  providers, alerts and performance pages. Captions in `readme.txt` and `README.md`.
- Reproducible with `scripts/screenshots/` (Playwright, demo site setup, lossless optimisation).
  `tests/rebrand_test.php` checks that captions and files match.
- Published by the 2.3.0 release deploy together with the readme.
- Issue: the #41 item "Update screenshots and usage examples for the 2.2 features" (done).
- Minor admin polish found while taking them: notices below the header, button icons,
  field widths, text contrast, sticky toolbar, live preview font and height, wind units.

### Later: admin interface modernization (separate, future version)

A larger modernization of the admin interface is out of scope for 2.3.0 and 2.4.0, apart
from the branded page header added in 2.3.0. It will be planned separately (own milestone
and issues) and should build on #34 (Unified Configuration Builder) rather than duplicate it.
Screenshots taken after 2.3.0 will need another update when that work ships.

### 2.4.0 – Configuration and reliability (planned, moved from 2.3.0)

| Issue | Title | Priority | Depends on |
|---|---|---|---|
Milestone: **2.4.0 – Configuration and reliability**. Board status in brackets.

| Issue | Title | Priority | Depends on |
|---|---|---|---|
| #41 | 2.4.0 Maintenance follow-ups (remaining items, see below) [Next] | High | – |
| #36 | 2.4.0 Weather Data Status and Reliable Fallback [Todo] | High | – |
| #34 | 2.4.0 Unified Configuration Builder [Next] | Medium | Block defaults "inherit" decision in #41 |
| #35 | 2.4.0 Saved Weather Configurations [Next] | Medium | #34; a shared export format with the settings-export fix below |

Remaining #41 items: block defaults override global settings (decision needed); hidden maps
retry forever; circular wind direction median; nearest FMI station; lone "°" without
tmax/tmin; widget day range 1–14 vs 3–10; attribution check duration; hard-coded Swedish
"Ingen fil vald" in `admin/admin.js`; `<!-- SVV-MOON -->` debug comments; committed
`node_modules`; readme pushed before the tag (**done** in 2.3.0 through the workflow change);
screenshots for 2.2 features (**done** in 2.3.0, see above). New: raw MET Norway Nowcast
symbol code (for example "clearsky night") in the provider comparison; "Show tides (tidvatten)"
label in the block inspector; capability errors in admin handlers answer HTTP 500 instead of 403.

Acceptance for every 2.4.0 issue: tests in `tests/run.php`, sv_SE and nb_NO strings, no change
to stored options or saved content without a migration, defaults unchanged for existing
sites, green CI.

### Exploration (no version yet)

| Issue | Title | Notes |
|---|---|---|
| #33 | Clearer Forecast Insights | Board status "Later / Under consideration"; kept there (an earlier draft of this file listed it under 2.4.0) |
| #37 | Multiple Locations | Builds on #35 (saved configurations) |
| #38 | Location-Specific Timezones | Astro and daily forecasts already use location time in parts (2.2.5); keep site timezone as default |
| #39 | Additional Map Layers | Needs licensing, privacy and performance review per layer |
| #40 | Development Principles | Standing issue, not a deliverable |
| Draft | "better weather tracker" | Draft item on the board without description; kept unchanged. Needs a description before it can be planned |

## Improvement proposals from the code review

Each proposal was checked against existing issues #1–#41. "Existing" means it belongs in that
issue; "New" means no issue covers it yet. **No issues were created**: new ones need your
approval first.

| Area | Finding (with location) | Issue | Priority |
|---|---|---|---|
| Security | Settings export/import handling of secrets; investigated 2026-12-06, backward-compatible proposal prepared, scheduling (2.3.1 or 2.4.0) pending owner decision | New, not yet filed | High |
| Security | Admin AJAX actions check capability and nonce (`admin/admin.php`, `includes/map-diagnostics.php`); custom tide endpoint uses `wp_safe_remote_get`. No action needed | – | – |
| Performance | Weather icons use `loading="eager" fetchpriority="high"` for every instance (`includes/class-renderer.php`), also below the fold and in hourly rows. Use it for the first instance only | New | Low |
| Performance | Hidden maps retry every 300 ms (`assets/map.js`) | #41 | High |
| Performance | Attribution check can take ~2.5 min | #41 | Medium |
| Accessibility | Icons have `alt=""` and the condition text (`$desc`) is only printed in some layouts, so inline/compact output gives screen readers no weather condition. Give the icon the condition as alt text when no text is shown | New | Medium |
| Accessibility | The map container has no accessible name or text alternative (`assets/map.js`, no `aria-` attributes). Add a label with the place name and keep the static fallback text | New | Medium |
| Weather providers | SMHI retired `pmp3g` without notice (fixed in 2.2.5). A scheduled CI job with network that calls each provider once and checks the response shape would catch the next change early | New (related to #36) | Medium |
| Weather providers | OpenWeatherMap uses `/data/2.5/weather`; keep under watch | – | Low |
| Weather providers | Wind direction median and FMI station choice | #41 | High |
| Cache | Transients only; no "last good result" when a provider fails | #36 | High |
| Gutenberg | Block defaults always override global settings | #41 / #34 | High |
| Gutenberg | Block variations for the layout presets (mini, hero, dashboard…) would make presets discoverable in the inserter | New (related to #34) | Low |
| UX | Visual builder and saved configurations | #34, #35 | Medium |
| UX | Hard-coded Swedish fallback string | #41 | Medium |
| Release | `node_modules/` (~2,300 files) and `.vs/` are committed; no `.gitignore` | #41 (node_modules); `.vs/` New | Medium |
| Docs | `licenses/THIRDPARTY.md` still says "SV Väder" and lists only five icons; the user guide PDF is from 1.9.0 | New | Low |

## GitHub changes (done 2026-12-06)

1. Repository renamed `K3NT4/spelhubben-weather` → `K3NT4/lumiri-weather` (history, issues, PRs, tags, releases, stars, secrets and permissions move with it; the old URL redirects with 301).
2. Description: "Lumiri Weather (formerly Spelhubben Weather) – Multiple sources. One weather experience. …"; homepage: the WordPress.org page.
3. Topics: `wordpress`, `wordpress-plugin`, `weather`, `gutenberg-block`, `shortcode`, `openlayers`, `smhi`, `yr`, `open-meteo`, `lumiri`.
4. Project 2 renamed "Lumiri Weather – Roadmap"; description and README updated.
5. Milestones closed (no open issues): `1.9.1 Checklist`, `2.1`, `v2.2.0 – Smart Maps & Premium Experience`. Created: `2.3.0 – Lumiri Weather rename`, `2.4.0 – Configuration and reliability`.
6. #34, #35, #36, #41: title prefix 2.3.0 → 2.4.0, milestone 2.4.0, Target version 2.4.0, comment with the reason. #41 also got a status comment (items done in 2.3.0, screenshots scheduled).
7. #42 "2.3.0 Rename to Lumiri Weather": milestone 2.3.0, board status In Progress, Target version 2.3.0.
8. Local remote: `https://github.com/K3NT4/lumiri-weather.git`.
9. Labels on all open roadmap issues (#33–#42) from the existing label set; new label `Branding` for the rename (#42, PR #43). The draft item "better weather tracker" cannot carry labels until it is converted to an issue.

Still manual: social preview upload (web UI), environment protection for `wordpress-org`.
