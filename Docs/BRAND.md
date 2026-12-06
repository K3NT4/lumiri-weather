# Lumiri Weather – Graphic identity

| | |
|---|---|
| Product name | **Lumiri Weather** (never translated) |
| Former name | Spelhubben Weather (use "Lumiri Weather, formerly Spelhubben Weather" during the transition) |
| Brand | Lumiri |
| Slogan | **Multiple sources. One weather experience.** (English, not translated) |
| Concept | Dark navy cloud, sun and cyan orbit with three data points (several sources combined into one forecast) |

## Files

| File | Size | Use | Shipped in plugin zip |
|---|---|---|---|
| `Docs/brand/lumiri-weather-logo-light.png` | 1268×758, RGBA | Logo with dark "Lumiri" text, for **light** backgrounds | No |
| `Docs/brand/lumiri-weather-logo-dark.png` | 1268×758, RGBA | Logo with white "Lumiri" text, for **dark** backgrounds | No |
| `Docs/brand/github-social-preview.png` | 1280×640, 442 KB | GitHub repository social preview (GitHub recommends 1280×640, under 1 MB) | No |
| `.wordpress-org/banner-772x250.png` | 772×250, 102 KB | WordPress.org banner | No (SVN assets) |
| `.wordpress-org/banner-1544x500.png` | 1544×500, 308 KB | WordPress.org banner (high DPI) | No (SVN assets) |
| `.wordpress-org/icon-128x128.png` | 128×128, 15 KB | WordPress.org icon | No (SVN assets) |
| `.wordpress-org/icon-256x256.png` | 256×256, 51 KB | WordPress.org icon (high DPI) | No (SVN assets) |
| `assets/brand/lumiri-weather-icon-128.png` | 128×128, 15 KB | Admin page header (shown at 48×48) | **Yes**, the only brand file in the zip |

WordPress.org requirements checked: exact sizes 772×250, 1544×500, 128×128 and 256×256;
PNG format; one format per asset name (no JPG/PNG duplicates, which WordPress.org would
treat ambiguously). The WebP copies in the delivered brand kit are not used: WordPress.org
plugin assets do not use WebP, and the repository already used PNG.

Not added to the repository: `lumiri-weather-logo.png` (byte-identical to the dark logo) and
`lumiri-weather-original.png` (1536×1024 concept master, 1 MB). Both remain in the brand kit.

## Light and dark themes

- **README (GitHub):** `<picture>` with `prefers-color-scheme: dark` shows the dark-background
  logo in GitHub's dark theme and the light-background logo otherwise.
- **WordPress admin:** wp-admin content is always light (the plugin follows that since 2.2.5),
  so the admin uses the square icon, which has its own navy background and works with every
  admin colour scheme. No logo with text is used in the admin.
- **Front end:** the weather card does not show the logo. The `spelhubben` style preset
  (labelled "Lumiri") keeps its existing colours so saved pages do not change appearance.

## Usage notes

- The logos are raster extractions, not vector masters. Check edges on coloured or textured
  backgrounds; prefer plain white or the navy of the banners. Ask for an SVG master before
  using the logo at large sizes or in print.
- Do not recolour the icon or place the light-background logo on dark backgrounds.
- Technical identifiers keep the old name and are not part of the brand: slug and text domain
  `spelhubben-weather`, shortcode `[spelhubben_weather]`, block
  `spelhubben-weather/spelhubben-weather`. See [rebranding-lumiri-weather.md](rebranding-lumiri-weather.md).
- Licence: the icon shipped in the plugin is listed in `licenses/THIRDPARTY.txt` under GPLv3,
  like the other icons. Trademark rights in the Lumiri name and logo are separate from the
  file licence; confirm the rights holder before adding any trademark notice.
