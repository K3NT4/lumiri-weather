# Rebranding: Spelhubben Weather → Lumiri Weather

Status: **Implemented on the branch; GitHub repository renamed and roadmap updated; awaiting review. Not merged, not tagged, not published.**
Branch: `chore/rebrand-lumiri-weather`
Baseline: `main` @ `c5aa92c` (2.2.5)

| | |
|---|---|
| Product name | Lumiri Weather |
| Former name | Spelhubben Weather |
| Brand | Lumiri |
| Tagline | Multiple sources. One weather experience. |
| GitHub repository | `lumiri-weather` (renamed from `spelhubben-weather`) |
| WordPress.org slug | `spelhubben-weather` (**unchanged**) |

This is a rename of an existing plugin, not a new plugin. Installations, settings,
content and WordPress.org updates must continue to work without any action from site owners.

---

## 1. Inventory

Scope: 152 tracked files (excluding the committed `node_modules/` and `.vs/`).
59 files contain `spelhubben` (case-insensitive), about 1,300 occurrences.

### 1.1 Key finding: almost all technical identifiers are already brand-neutral

Most internal contracts use the historical `sv_vader` / `svv` prefix, not `spelhubben`.
These stay as they are and are not covered by the rename:

| Contract | Identifier | Where |
|---|---|---|
| Options | `sv_vader_options`, `sv_vader_stats`, `sv_vader_review_started_at`, `sv_vader_review_dismissed` | `includes/options.php`, `includes/reviews.php` |
| Settings group | `sv_vader_group` | `admin/admin.php` |
| Hooks | `sv_vader_render_assets`, `sv_vader_api_lang`, `sv_vader_hour_time_format`, `sv_vader_wmo_text` | `includes/*` |
| AJAX | `svv_check_attrib`, `svv_preview_shortcode`, `svv_load_wporg_showcase`, `svv_map_status` | `admin/admin.php`, `includes/map-diagnostics.php` |
| Admin pages | `sv-vader`, `sv-vader-alerts`, `sv-vader-shortcodes`, `sv-vader-performance` | `admin/admin.php` |
| Widget | `sv_vader_widget` (option `widget_sv_vader_widget`) | `includes/Widget/class-widget.php` |
| Script/style handles | `sv-vader-*` | `includes/class-assets.php` |
| Constants, classes, functions | `SV_VADER_*`, `SV_Vader_*`, `sv_vader_*` | everywhere |
| Legacy block | `sv/vader` | `includes/class-block.php` |
| CSS / JS globals | `.sv-vader`, `.svv-*`, `window.SVV` | `assets/*` |

There are no REST routes and no cron hooks of the plugin's own (uninstall only clears cron
events by prefix, as a precaution).

### 1.2 Technical identifiers that contain `spelhubben` (KEEP)

| Identifier | Type | Why it must stay |
|---|---|---|
| `spelhubben-weather` | WordPress.org slug, plugin folder | Changing it creates a new plugin; existing sites stop receiving updates |
| `spelhubben-weather.php` | Main plugin file | Plugin basename (`spelhubben-weather/spelhubben-weather.php`) identifies the active plugin; renaming deactivates it on update |
| `spelhubben-weather` | Text domain | Must match the slug for translate.wordpress.org language packs |
| `languages/spelhubben-weather-*` | Translation files | File names are derived from the text domain; the JSON hash is `md5('blocks/spelhubben-weather/index.js')` |
| `blocks/spelhubben-weather/` | Block folder | The path is part of the JSON translation file hash |
| `spelhubben-weather/spelhubben-weather` | Block name | Stored in `post_content` of every page that uses the block; renaming breaks saved content ("unsupported block") |
| `spelhubben-weather/*` | Block pattern names and pattern category | May be referenced by themes and saved content |
| `[spelhubben_weather]` | Shortcode | Used in site content |
| `spelhubben_weather` | WPBakery element base | Stored in WPBakery content |
| `svv-style-spelhubben`, `style_preset="spelhubben"` | Style preset key and CSS class | Stored in shortcodes, block attributes, widget settings |
| `.spelhubben-weather` | Wrapper CSS class | Sites may target it in custom CSS |
| `spelhubben_<salt>_*`, `spelhubben_plugins_list_v2` | Transient keys | Renaming only causes a cache miss, but there is no benefit; uninstall cleans these prefixes |
| `spelhubben_weather_*`, `spelhubben-weather_*` and transient prefixes in `uninstall.php` | Uninstall cleanup | Must keep removing data written by older versions |
| `spelhubben-weather-settings-*.json` | Settings export file name | Harmless; may change (see 2.3) |
| `SLUG: spelhubben-weather` | Deploy workflows | WordPress.org SVN target |
| `Contributors: spelhubben` | readme.txt | WordPress.org user account, not a brand |
| `$user = 'spelhubben'` | WP.org plugin showcase | Queries the WordPress.org author account |
| `package.json` `name` | npm (private) | Not published; may change (see 2.3) |

### 1.3 Public brand references (CHANGE)

| Area | Files | Notes |
|---|---|---|
| Plugin header | `spelhubben-weather.php` | `Plugin Name`, `Author` (keep `Text Domain`) |
| Constants | `includes/constants.php` | `SV_VADER_PLUGIN_NAME`, `SV_VADER_AUTHOR` (values only) |
| Admin UI | `admin/admin.php`, `admin/page-*.php` | Menu title, page titles, help texts, review prompt |
| Block | `blocks/spelhubben-weather/block.json`, `index.js` | `title`, preview text, help text; style preset label |
| Widget, patterns, WPBakery | `includes/Widget/class-widget.php`, `includes/class-block.php`, `includes/integrations/vc.php` | Display names only |
| Showcase / reviews | `includes/class-wporg-plugins.php`, `includes/reviews.php` | Heading "Other plugins by …", review prompt |
| Style preset label | `includes/presets.php` | Label "Spelhubben" → "Lumiri"; key stays |
| HTTP User-Agent | `includes/providers.php`, `includes/class-wporg-plugins.php` | `Spelhubben-Weather/x` → `Lumiri-Weather/<version>` (MET Norway requires an identifying UA) |
| NOAA `application` parameter | `includes/providers.php` | Free-text app identifier → `lumiri-weather` |
| Translations | `languages/*.pot`, `*.po`, `*.mo`, `*.l10n.php`, `*.json` | 20 source strings (see 1.4) |
| Documentation | `README.md`, `readme.txt`, `Docs/FAQ.md`, `Docs/CONSENT_API_AUDIT.md`, `licenses/THIRDPARTY.*` | Names, links, "formerly" notice |
| Code comments / docblocks | various | `@package`, file headers (low priority, no runtime effect) |
| Graphics | `.wordpress-org/banner-*.png` | Banners contain the text "Spelhubben Weather" and need new artwork. Icon has no text and can stay |
| Screenshots | `.wordpress-org/screenshot-1.png` … `-12.png` | Replaced in 2.3.0 with screenshots from a LocalWP test site (`scripts/screenshots/`) |

**Do not change (history):** changelog entries in `readme.txt`/`README.md`, `Docs/RELEASE-*.md`,
`Docs/spelhubben-weather-user-guide-1.9.0.pdf`, Git tags and old release notes.

**Copyright lines** (`Copyright (C) 2026 Spelhubben`): a rename does not transfer copyright.
They stay unchanged unless the rights holder actually changes (decision needed, see 5).

### 1.4 Translatable strings affected (20 of 531)

`Spelhubben Weather` (×2 contexts), `Spelhubben`, the four `Spelhubben Weather – <page>` titles,
the setup checklist (3), tide help texts (3), cache/performance help, icon style help,
showcase heading and loading text, review prompt (×1, shared), block preview text,
`Spelhubben Weather (legacy)`.

Changing a source string invalidates its existing translation. Plan:
- Update the `.pot` file and the bundled `sv_SE` and `nb_NO` catalogs, then rebuild `.mo`, `.l10n.php` and `.json`.
- Other languages on translate.wordpress.org show the English string ("Lumiri Weather") until translators update it. Brand names are rarely translated, so the visible effect is small.

### 1.5 GitHub and external services

| Item | Current | Action |
|---|---|---|
| Repository | `K3NT4/spelhubben-weather` (public, 0 stars) | Rename to `lumiri-weather` (after approval) |
| Description | Outdated (lists only 4 providers) | New description with tagline |
| Issues | #33–#41 open (roadmap), #1–#32 closed | Keep; add rebrand issue |
| Milestones | `1.9.1 Checklist` (open, all closed), `2.1` (open, all closed), `v2.2.0 – Smart Maps…` (open, all closed), `1.9.0` (closed) | Close the three finished milestones; add `2.3.0` and `Rebrand to Lumiri Weather` |
| Roadmap | GitHub Project `users/K3NT4/projects/2` (linked from readme.txt) | Rename to "Lumiri Weather – Roadmap" (requires `gh auth`; the project is user-level and unaffected by the repo rename) |
| Actions secrets | `SVN_USERNAME`, `SVN_PASSWORD` | Kept by GitHub on rename; no change |
| WordPress.org | slug `spelhubben-weather` | Display name follows `readme.txt` `=== … ===` on the next release; no slug change |
| translate.wordpress.org | project `wp-plugins/spelhubben-weather` | Unchanged |
| Links in docs | `github.com/K3NT4/spelhubben-weather/...` (7) | Update; GitHub redirects old URLs |
| Local remote | `origin = https://github.com/K3NT4/spelhubben-weather.git` | `git remote set-url` after the rename |

The GitHub data was read from the public API because `gh` is not logged in on this machine.
The GitHub Project could therefore not be read; roadmap comparison in section 4 is based on
the issues, which mirror the project.

---

## 2. Implementation plan

Each step is one commit (or a few small ones). Tests run after every step.

### Step 1 – Central brand values
- `SV_VADER_PLUGIN_NAME` = `Lumiri Weather`, `SV_VADER_AUTHOR` = `Lumiri`.
- Add `SV_VADER_PLUGIN_FORMER_NAME` = `Spelhubben Weather` and `SV_VADER_TAGLINE`.
- Plugin header: `Plugin Name: Lumiri Weather`, `Author: Lumiri`. (The description was left unchanged during implementation so its translations stay valid.)

### Step 2 – Admin UI, block, widget, patterns
- Replace the visible name in all 20 strings. Page titles become `Lumiri Weather – Settings`, etc.
- Settings and setup pages show one line: "Lumiri Weather, formerly Spelhubben Weather" for the transition period (controlled by one helper, easy to remove later).
- Block: `title` "Lumiri Weather"; add `keywords` `lumiri`, `spelhubben` so searching the old name still finds the block. Same for the pattern category label.
- Style preset: label "Lumiri", key `spelhubben` kept.

### Step 3 – Backward-compatible aliases (new, optional)
- Primary shortcode `[lumiri_weather]` in examples and Quick Builder. The former name, `[spelhubben_weather]`, still renders saved content. Both names use the same handler, asset detection and admin preview support.
- Style preset alias `lumiri` → normalized to `spelhubben` (stored values stay identical; CSS class unchanged).
- Not proposed: new block name (would duplicate the block in the inserter and fork saved content), `lumiri_*` hook aliases (the hooks are already brand-neutral `sv_vader_*`), option migration (no option contains the brand).

### Step 4 – Outbound identifiers
- One User-Agent `Lumiri-Weather/<version> (+https://wordpress.org/plugins/spelhubben-weather/)` for all providers and the WP.org API (also resolves an item in #41).
- NOAA `application=lumiri-weather`.

### Step 5 – Translations
- Regenerate `.pot`, update `sv_SE`/`nb_NO` `.po`, rebuild `.mo` (msgfmt), `.l10n.php` and block `.json` (format checked by `tests/i18n_test.php`).

### Step 6 – Documentation
- `README.md`, `readme.txt`: new title, tagline, "formerly Spelhubben Weather" notice, updated GitHub and roadmap links, new changelog entry. Old changelog entries unchanged.
- `readme.txt` short description keeps the word "Spelhubben" once, so WordPress.org search for the old name still finds the plugin.
- `Docs/FAQ.md`, `Docs/CONSENT_API_AUDIT.md`, `licenses/THIRDPARTY.*`.
- New `Docs/ROADMAP.md` (see section 4).

### Step 7 – CI / release safeguards
- Keep `SLUG: spelhubben-weather` in both deploy workflows; add a release check that fails if the slug, text domain, main file name, block name or shortcode tag change.
- Regression tests (see section 3).
- `package.json` `name` → `lumiri-weather` (private, no effect on the build).

### Step 8 – GitHub (after explicit approval, see 6)
- Rename the repository, update description and topics, update remote, close finished milestones, create milestones, rename the Project.

### Out of scope for this branch (proposed for later)
- New banner artwork (manual design work).
- Renaming the `sv_vader` / `svv` prefixes (high risk, no user benefit).
- Removing committed `node_modules/` and `.vs/` (separate cleanup, tracked in #41).

---

## 3. Test plan

| Area | How |
|---|---|
| Existing suites | `php tests/run.php` (baseline: 174 checks, all pass on PHP 8.5), `node tests/map_runtime_test.js` (pass), `npm run check:release` |
| Translations | `tests/i18n_test.php` against WordPress' l10n reader (needs a WordPress download; runs in CI) |
| New regression tests | Slug, text domain, main file, block name, block folder and JSON hash, shortcode `spelhubben_weather` and alias `lumiri_weather`, style preset `spelhubben` and alias `lumiri`, option name `sv_vader_options`, widget id, admin page slugs, uninstall prefixes, deploy workflow `SLUG`, User-Agent format |
| Fresh install / upgrade | Manual in a local WordPress: install 2.2.5 from WordPress.org, configure, add block/shortcode/widget, then upgrade to the branch build (zip with folder `spelhubben-weather`). Check: plugin stays active, settings kept, content renders, no "unsupported block" |
| Providers | Live smoke test of all providers in the admin diagnostics (network needed; done manually) |
| Cache | Clear cache, check hit/miss counters in Performance |
| WordPress.org | Plugin Check (PCP) on the built zip; `readme.txt` validator |
| CI/CD | All Quality workflow jobs green on the PR; deploy workflow is not triggered (no tag) |

### 3.1 Results on LocalWP (2026-12-06)

Two separate LocalWP sites, kept for later tests. No existing site was changed. The 2.3.0
package was built from the branch with `.distignore` (folder `spelhubben-weather`, 2.1 MB,
no docs, tests or `scripts/`).

| Site | Setup |
|---|---|
| Lumiri Weather – Upgrade Test (`lumiri-upgrade-test.local`) | WordPress 7.1.5, PHP 8.2.29, MySQL 8.4, nginx, Twenty Twenty-One; WP_DEBUG and SCRIPT_DEBUG on |
| Lumiri Weather – Clean Install (`lumiri-clean-install.local`) | WordPress 7.1.5, PHP 8.5.13, MySQL 8.4, nginx, Twenty Twenty-Five; WP_DEBUG and SCRIPT_DEBUG on |

| Check | Result |
|---|---|
| Upgrade 2.2.5 (from WordPress.org) → 2.3.0 with the WordPress upgrader | Plugin stays active; `sv_vader_options` and `widget_sv_vader_widget` byte-identical before and after |
| Saved content after upgrade | 8 shortcode variants (incl. `style_preset="spelhubben"`, comparison, tides, Leaflet), 2 blocks, the legacy `sv/vader` block and the classic widget: same number of cards and same CSS classes as on 2.2.5; no unrendered shortcodes |
| New aliases | `[lumiri_weather]` renders; `style_preset="lumiri"` gives `svv-style-spelhubben` |
| Fresh install of 2.3.0 | Activates; defaults as in 2.2.5 (option is created on first save, unchanged behaviour); block and shortcode render |
| Sidebar and other areas | Classic widget in a theme sidebar, block in a column next to the content, block preset `sidebar` and compact layout all render |
| Plugin Check 2.2.0 | 0 errors, 0 warnings on both sites, including experimental and low-severity checks |
| PHP logs | No notices, warnings or errors from the plugin (`debug.log`, php-fpm log). WP-CLI itself logs deprecations on PHP 8.5 |
| JavaScript | No console errors or page errors on the front-end pages, admin pages and block editor (Playwright); only a WordPress core notice in the editor |
| Settings import/export | Tested over HTTP with login and nonces; all checks pass |
| Providers (live) | Open-Meteo, SMHI, Yr, MET Norway Nowcast and FMI return data (FMI and Nowcast only within their coverage). OpenWeatherMap and WeatherAPI.com not tested (no keys) |

Found and fixed during these tests (existed in 2.2.5): dark block preview with the light
"Modern" admin colour scheme; wrong "Recent updates" age on sites outside UTC. Note for
testers: MET Norway answers HTTP 403 when the contact is an `example.com` address.

---

## 4. Roadmap – "Lumiri Weather – Roadmap" (draft)

Compared with the code on `main` (2.2.5):

**Done (verified in code and closed):** 1.9.x moon phases (#4), tides (#5), theme option (#2);
2.1 provider registry, nowcast, diagnostics, hourly, tides, CI (#14–#20);
2.2 smart map engine, static fallback, diagnostics, astro, layouts/presets, hourly timeline,
insights, block patterns, style presets (#21–#30); 2.2.5 maintenance (#32).

**Milestone hygiene:** `1.9.1 Checklist`, `2.1` and `v2.2.0 – Smart Maps…` are still open
with no open issues. Close them. Issues #33–#41 have no milestone.

**Proposed milestones:**

| Milestone | Content | Priority | Depends on |
|---|---|---|---|
| Rebrand to Lumiri Weather (2.3.0) | This branch | High | – |
| 2.3.x Maintenance | #41 bugs: circular wind median, nearest FMI station, hidden map retry loop, lone "°", widget day range, attribution check time limit, hard-coded Swedish string, `[sv_vader]` preview, debug comments; release process: remove `node_modules`, readme pushed before tag | High | – |
| 2.4.0 Configuration | #34 builder, #35 saved configurations, block defaults "inherit" (#41) | Medium | #34 before #35 |
| 2.4.0 Reliability | #36 last successful data + stale indicator, #33 clearer insights | Medium | Cache layer |
| Exploration | #37 multiple locations, #38 per-location timezone, #39 map layers | Low | #35 for #37 |
| Principles | #40 (kept as a standing issue) | – | – |

No planned feature is removed. The 2.3.0 feature issues (#34–#36) move to 2.4.0 only if
2.3.0 is used for the rename (decision needed, see 5).

**Technical debt found:** committed `node_modules` (~2,300 files, Windows esbuild binary) and
`.vs/`; no `.gitignore`; `readme.txt` is pushed to WordPress.org before the release tag;
four different User-Agent strings; outdated repo description; user guide PDF from 1.9.0.

Each milestone gets acceptance criteria in its issue: tests in `tests/run.php`, translations
for sv_SE/nb_NO, no change to stored options or saved content, green CI.

---

## 5. Risks

| Risk | Impact | Mitigation |
|---|---|---|
| Renaming slug, main file, folder or text domain | Sites lose updates or the plugin is deactivated | Not changed; new regression and release checks lock them |
| Renaming block name or shortcode | Saved content breaks | Not changed; aliases only |
| Changed source strings | Translations missing until updated | Update bundled sv/nb now; other locales fall back to English brand name |
| WordPress.org display name change | Users search for the old name | "formerly Spelhubben Weather" in readme; keyword in block |
| WordPress.org trademark review | Name may be checked by the plugin team | Ensure "Lumiri" is a name you have the right to use |
| GitHub rename | Old clone URLs and links | GitHub redirects automatically, until a new repo named `spelhubben-weather` is created under the same account – never do that |
| `readme.txt` push on main | `wporg-assets.yml` publishes readme and assets to WordPress.org on every push to `main` touching `readme.txt` | Merging this branch publishes the new name to WordPress.org immediately. Needs a decision (see 6) |
| Case-sensitive paths | A `docs/` folder next to `Docs/` breaks on Windows/macOS | This document is in the existing `Docs/` folder |

---

## 6. Decisions (2026-12-06)

1. Plan and KEEP/CHANGE classification approved, including the aliases `[lumiri_weather]`, `style_preset="lumiri"` and the block keyword `spelhubben`. Documentation stays in `Docs/`.
2. Version **2.3.0** for the rename. Work planned for 2.3.0 moves to 2.4.0; reasoning recorded in [ROADMAP.md](ROADMAP.md).
3. `Author: Lumiri`. Copyright lines and licence terms unchanged until the rights holder is confirmed.
4. Showcase heading "More plugins by Lumiri", technical link to the WordPress.org account `spelhubben` kept. Checked 2026-12-06: the account has one plugin (`spelhubben-weather`), which the showcase excludes, so no non-Lumiri product is listed.
5. `wporg-assets.yml` change approved; no name, graphics or description may reach WordPress.org before the release. All deploy workflows reviewed.
6. Repository rename to `lumiri-weather` approved (no new repository). Project title "Lumiri Weather – Roadmap".
7. Official graphics delivered (`lumiri-weather-brand.zip`); integrated as described in [BRAND.md](BRAND.md).
8. Screenshots were first planned for after 2.3.0, then taken during the 2.3.0 LocalWP tests from a real WordPress installation (12 screenshots, `scripts/screenshots/`). Minor admin polish was included; a larger admin modernization is handled separately later.
9. No merge to `main`, release tag or WordPress.org publishing before final approval.

## 7. Manual actions (cannot be done from the repository)

- GitHub: repository, description, topics, project and milestones are done (see "GitHub changes" in [ROADMAP.md](ROADMAP.md)). The social preview image can only be uploaded in the web UI (Settings → General → Social preview): `Docs/brand/github-social-preview.png`.
- GitHub environment `wordpress-org`: both publishing workflows now run in it. GitHub creates it automatically on first use without protection; add yourself as required reviewer (Settings → Environments) so every WordPress.org publish needs an approval click.
- Manual WordPress test (upgrade from 2.2.5, fresh install, editor, widget, providers), section 3.
- WordPress Plugin Check on the built zip.
- After the release: run "Update WordPress.org assets" only if assets change between releases (the release deploy already publishes readme and `.wordpress-org/`). The new screenshots are published with the 2.3.0 release deploy.
- Optional: contact plugins@wordpress.org only if you later want the display name reviewed; a slug change is not possible and is not needed.

## 8. Log

| Date | Step | Result |
|---|---|---|
| 2026-12-06 | Inventory and plan | This document. Baseline tests: PHP suites pass (174 checks), map runtime passes |
| 2026-12-06 | Plan approved | Decisions in section 6 |
| 2026-12-06 | Brand constants, plugin header | `d088122` |
| 2026-12-06 | Admin, block, widget, patterns, admin header | `7411055` |
| 2026-12-06 | Aliases, User-Agent, NOAA app id | `5c3b812` |
| 2026-12-06 | Translations | `ff11700` |
| 2026-12-06 | Publishing safeguards | `6e785a6` |
| 2026-12-06 | Graphics | `3a25134` |
| 2026-12-06 | Docs, 2.3.0, rebrand tests | `86b8aa3` |
| 2026-12-06 | Roadmap, brand guide, this report | `bf3a9b7` |
| 2026-12-06 | GitHub: repository renamed, description, topics, project, milestones, issues #34–#36, #41, new #42; remote updated | see ROADMAP.md |

## 9. Result

### Changed
Public name, author, admin menu and page titles, branded admin header (icon, slogan,
"Formerly Spelhubben Weather", filter `sv_vader_show_former_name`), block title and keywords,
widget, pattern category label, WPBakery name, showcase heading, style preset label "Lumiri",
User-Agent `Lumiri-Weather/<version> (+plugin page)`, NOAA `application`, sv_SE/nb_NO
catalogs, readme.txt, README.md, FAQ, consent audit, third-party notice, WordPress.org
banners and icons, npm package name (private), version 2.3.0.

### Kept (locked by `tests/rebrand_test.php`)
Slug, plugin folder and main file `spelhubben-weather`; text domain and translation file
names; block `spelhubben-weather/spelhubben-weather` and folder (translation hash); legacy
block `sv/vader`; pattern names and category; editor script handle; `[spelhubben_weather]`
(canonical) and WPBakery base; style preset key `spelhubben` and `.svv-style-spelhubben`;
wrapper classes `.sv-vader .spelhubben-weather`; options `sv_vader_options` and others; settings
group; admin page slugs `sv-vader*`; AJAX actions; widget id `sv_vader_widget`; hooks
`sv_vader_*`; transient keys; uninstall prefixes; deploy `SLUG: spelhubben-weather`;
`Contributors: spelhubben`; showcase account `spelhubben`; copyright lines.
No data migration was needed: no stored key contains the brand.

### Tests (local, PHP 8.5.13)
- `php tests/run.php`: all 8 suites pass, 264 checks (baseline 174; +90 in `rebrand_test.php`).
- `node tests/map_runtime_test.js`: pass (assets unchanged).
- `php -l` on every PHP file: no errors.
- Translations: `msgfmt -c` passes; `.po`, `.mo` and `.l10n.php` verified identical (533 messages each for sv_SE and nb_NO); no "Spelhubben" left in catalogs.
- Admin header rendered with WordPress stubs; filter hides the former-name note.
- Package simulated with `.distignore`: 2.0 MB, one brand file (`assets/brand/lumiri-weather-icon-128.png`), no `Docs/`, `.wordpress-org/` or WebP.
- Not run locally: `tests/i18n_test.php` (needs a WordPress core download, which was not permitted in this session; runs in CI), `npm run check:release` (needs `npm ci` with network; runs in CI), WordPress Plugin Check, and a real WordPress upgrade/install test.

### Remaining risks
- `.l10n.php` and the block JSON were generated with a custom script instead of `wp i18n make-php/make-json`, because wp-cli could not be downloaded. They match the `.mo` files exactly, and CI's `i18n_test.php` checks them against WordPress' own reader.
- The `.pot` was edited, not regenerated with `wp i18n make-pot`; line references are unchanged from 2.2.5. Regenerate with wp-cli before the release if possible.
- Other languages on translate.wordpress.org show the English brand strings until translators update them.
- Never create a new repository named `spelhubben-weather` under K3NT4: it would break GitHub's redirect from the old URL.
- The brand icon ships under GPLv3 (WordPress.org requires GPL-compatible files); trademark rights are separate.

### Recommended version
**2.3.0** (minor): visible rename and new aliases, no breaking change, no migration.
Patch releases for fixes found during review: 2.3.1.
