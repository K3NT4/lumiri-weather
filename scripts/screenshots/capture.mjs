// Reproducible WordPress.org screenshots for Lumiri Weather.
//
// Usage (see README.md in this folder):
//   SITE=http://lumiri-clean-install.local CREDENTIALS=/path/credentials.txt node capture.mjs
//   (or WP_USER / WP_PASS instead of CREDENTIALS)
//   ONLY=forecast,map node capture.mjs   # capture a subset
//
// Output: output/screenshot-N.png and output/console.txt.
// Nothing is written to the WordPress site except what a logged-in admin's page
// views cause (statistics, map diagnostics).
import { chromium } from 'playwright';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const OUT = path.join(here, 'output');
const SITE = (process.env.SITE || 'http://lumiri-clean-install.local').replace(/\/$/, '');
let user = process.env.WP_USER, pass = process.env.WP_PASS;
if (process.env.CREDENTIALS) {
	const c = fs.readFileSync(process.env.CREDENTIALS, 'utf8');
	user = c.match(/^User: (.+)$/m)[1].trim();
	pass = c.match(/^Password: (.+)$/m)[1].trim();
}
if (!user || !pass) throw new Error('Set CREDENTIALS or WP_USER and WP_PASS');
const ONLY = (process.env.ONLY || '').split(',').filter(Boolean);
const ADMIN = { width: 1380, height: 900 };
const FRONT = { width: 1192, height: 420 };
fs.mkdirSync(OUT, { recursive: true });

const problems = [];
function watch(page, label) {
	page.on('console', (m) => {
		// OpenLayers warns once while a map container is still being laid out.
		// Known WordPress core notice in the block editor, not caused by the plugin.
		const ignore = /map container's width or height are 0|global-styles-css-custom-properties-inline-css was added to the iframe/;
		if (m.type() === 'error' || (m.type() === 'warning' && !ignore.test(m.text()))) {
			problems.push(`[${label}] ${m.type()}: ${m.text()}`);
		}
	});
	page.on('pageerror', (e) => problems.push(`[${label}] pageerror: ${e.message}`));
}

// Make sure every weather card on the page has data and no error state.
async function assertWeather(page, label) {
	await page.waitForSelector('.sv-vader', { timeout: 30000 });
	const bad = await page.evaluate(() => {
		const out = [];
		document.querySelectorAll('.sv-vader').forEach((el) => {
			const t = el.innerText;
			if (/Request failed|No weather data|Could not|error/i.test(t)) out.push(t.slice(0, 120));
			if (!/°/.test(t)) out.push('no temperature: ' + t.slice(0, 80));
		});
		return out;
	});
	if (bad.length) problems.push(`[${label}] weather card problem: ${bad.join(' | ')}`);
}

async function scrollTo(page, selector, offset = 24) {
	await page.evaluate(([sel, off]) => {
		const el = document.querySelector(sel);
		if (el) window.scrollTo(0, el.getBoundingClientRect().top + window.scrollY - off);
	}, [selector, offset]);
	await page.waitForTimeout(400);
}

async function openMap(page, verifyTiles = true) {
	const tile = verifyTiles ? page.waitForResponse((response) => {
		const url = new URL(response.url());
		return url.hostname.endsWith('tile.openstreetmap.org') && response.ok();
	}, { timeout: 30000 }) : Promise.resolve();
	await Promise.all([tile, page.goto(`${SITE}/map/`, { waitUntil: 'load' })]);
	await page.locator('.svv-map canvas').waitFor({ timeout: 30000 });
	await page.getByRole('note', { name: 'Map data attribution' }).waitFor();
	if (verifyTiles) await page.waitForLoadState('networkidle', { timeout: 15000 });
}

async function frontend(page, slug) {
	if (slug === 'map') {
		await openMap(page);
	} else {
		await page.goto(`${SITE}/${slug}/`, { waitUntil: 'load' });
	}
	await assertWeather(page, slug);
}

async function verifyMobileForecast(page) {
	const track = page.locator('.svv-hourly');
	await track.waitFor();
	await page.locator('.svv-hourly-hint').waitFor();
	await page.locator('.svv-forecast').waitFor();
	const fitsPage = () => page.evaluate(() =>
		document.documentElement.scrollWidth <= document.documentElement.clientWidth
	);
	if (!await fitsPage()) throw new Error('Mobile page overflows horizontally');
	if (!await track.evaluate((el) => el.scrollWidth > el.clientWidth)) {
		throw new Error('The mobile forecast has no hours to scroll to');
	}

	await track.focus();
	await page.keyboard.press('ArrowRight');
	await page.waitForFunction(() => document.querySelector('.svv-hourly').scrollLeft > 0);
	await track.evaluate((el) => { el.scrollLeft = 0; el.blur(); });
	await track.scrollIntoViewIfNeeded();
	const bounds = await track.boundingBox();
	const y = Math.round(bounds.y + 35);
	const x = Math.round(bounds.x + bounds.width * 0.8);
	const touch = await page.context().newCDPSession(page);
	await touch.send('Input.dispatchTouchEvent', { type: 'touchStart', touchPoints: [{ x, y }] });
	for (let step = 1; step <= 8; step++) {
		await touch.send('Input.dispatchTouchEvent', {
			type: 'touchMove', touchPoints: [{ x: x - step * 20, y }],
		});
	}
	await touch.send('Input.dispatchTouchEvent', { type: 'touchEnd', touchPoints: [] });
	await page.waitForFunction(() => document.querySelector('.svv-hourly').scrollLeft > 20);
	if (!await fitsPage() || await page.evaluate(() => window.scrollX !== 0)) {
		throw new Error('Swiping the forecast moved the entire page');
	}
	// Start the screenshot from a fresh page so touch inertia cannot shift the track.
	await page.reload({ waitUntil: 'load' });
	await track.waitFor();
	await page.evaluate(() => window.scrollTo(0, 0));
	if (await track.evaluate((el) => el.scrollLeft !== 0)) {
		throw new Error('The mobile forecast did not reset to its first hour');
	}
}

async function checkScreenshotInputs(page) {
	await page.goto(`${SITE}/wp-admin/admin.php?page=sv-vader`, { waitUntil: 'load' });
	for (const key of ['owm_api_key', 'weatherapi_api_key', 'tide_api_key', 'tide_custom_endpoint', 'yr_contact']) {
		const input = page.locator(`input[name="sv_vader_options[${key}]"]`);
		if (!await input.count()) continue;
		const value = await input.inputValue();
		if (value && !(key === 'yr_contact' && value === 'https://wordpress.org/plugins/spelhubben-weather/')) {
			throw new Error(`The screenshot site has a non-demo value in ${key}`);
		}
	}
	const debug = page.locator('#query-monitor, #wp-debug-bar, #debug-bar');
	if (await debug.count()) throw new Error('Disable WordPress debugging panels on the screenshot site');
}

const shots = [
	{ n: 1, id: 'forecast', slug: 'forecast' },
	{ n: 2, id: 'map', slug: 'map' },
	{ n: 3, id: 'sidebar', slug: 'sidebar' },
	{ n: 4, id: 'alerts-front', slug: 'alerts', run: (p) => p.locator('.svv-alert-mini').first().waitFor({ timeout: 5000 }) },
	{ n: 5, id: 'compare', slug: 'compare', run: async (p) => {
		const statuses = p.locator('.svv-provider-status');
		if (await statuses.count() !== 5) throw new Error('The comparison must show all five providers');
		const available = await p.locator('.svv-provider-status.is-ok').count();
		console.log(`Comparison: ${available}/5 sources returned usable data`);
	} },
	{ n: 6, id: 'mobile', slug: 'mobile', mobile: true, run: verifyMobileForecast },
	// Block editor.
	{ n: 7, id: 'block-editor', height: 1010, run: async (p) => {
		const [pg] = await (await p.request.get(`${SITE}/wp-json/wp/v2/pages?slug=forecast&_fields=id`)).json();
		await p.goto(`${SITE}/wp-admin/post.php?post=${pg.id}&action=edit`, { waitUntil: 'load' });
		await p.waitForFunction(() => window.wp && wp.data && wp.data.select('core/block-editor').getBlocks().length > 0, null, { timeout: 60000 });
		await p.evaluate(() => {
			const prefs = wp.data.dispatch('core/preferences');
			prefs.set('core/edit-post', 'welcomeGuide', false);
			prefs.set('core', 'fixedToolbar', false);
			const b = wp.data.select('core/block-editor').getBlocks().find((x) => x.name === 'spelhubben-weather/spelhubben-weather');
			wp.data.dispatch('core/block-editor').selectBlock(b.clientId);
			(wp.data.dispatch('core/editor').openGeneralSidebar || wp.data.dispatch('core/edit-post').openGeneralSidebar)('edit-post/block');
		});
		const canvas = p.frameLocator('iframe[name="editor-canvas"]');
		await canvas.locator('.sv-vader').first().waitFor({ timeout: 60000 });
		await p.waitForTimeout(2500);
		await p.keyboard.press('Escape').catch(() => {});
	} },
	// Admin.
	{ n: 8, id: 'shortcodes', height: 1390, run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader-shortcodes`, { waitUntil: 'load' });
		await p.locator('.svv-b-style-preset').selectOption({ label: 'Lumiri' });
		await p.locator('.svv-b-generate').click();
		const shortcode = await p.locator('.svv-sc-preview').inputValue();
		if (!shortcode.startsWith('[lumiri_weather ') || !shortcode.includes('style_preset="lumiri"')) {
			throw new Error('Quick Builder did not generate the primary Lumiri shortcode and preset');
		}
		await p.waitForFunction(() => /^OK/.test(document.querySelector('.svv-live-status')?.textContent || ''));
		const card = p.frameLocator('.svv-live-frame').locator('.sv-vader');
		await card.waitFor();
		if (!/°/.test(await card.innerText())) throw new Error('Shortcode preview has no temperature');
		await p.locator('.svv-sc-preview').blur();
		await p.evaluate(() => window.scrollTo(0, 0));
	} },
	{ n: 9, id: 'settings', height: 670, run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader`, { waitUntil: 'load' });
	} },
	{ n: 10, id: 'providers', height: 760, run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader`, { waitUntil: 'load' });

		const providers = p.locator('tr').filter({ has: p.locator('input[name="sv_vader_options[owm_api_key]"]') });
		const contact = p.locator('tr').filter({ has: p.locator('input[name="sv_vader_options[yr_contact]"]') });
		await scrollTo(p, 'input[name="sv_vader_options[owm_api_key]"]', 390);
		const first = await providers.boundingBox();
		const last = await contact.boundingBox();
		return { x: first.x - 12, y: first.y - 6, width: first.width + 24, height: last.y + last.height - first.y + 12 };
	} },
	{ n: 11, id: 'alerts-admin', height: 1380, run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader-alerts`, { waitUntil: 'load' });
	} },
	{ n: 12, id: 'performance', height: 905, run: async (p) => {
		// Map diagnostics are reported by administrators' front-end visits.
		const report = p.waitForResponse((response) =>
			response.ok() && response.url().endsWith('/wp-admin/admin-ajax.php') &&
			response.request().postData()?.includes('action=svv_map_status'),
		{ timeout: 15000 });
		await Promise.all([report, openMap(p, false)]);
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader-performance`, { waitUntil: 'load' });
	} },
	{ n: 13, id: 'dark', slug: 'dark' },
];

// A subset can be used for review, but installing should require a full clean run.
if (!ONLY.length) fs.writeFileSync(path.join(OUT, 'console.txt'), 'Capture in progress\n');

const browser = await chromium.launch();
const admin = await browser.newContext({ viewport: ADMIN, locale: 'en-US', timezoneId: 'Europe/Stockholm' });
const front = await browser.newContext({ viewport: FRONT, locale: 'en-US', timezoneId: 'Europe/Stockholm' });
const phone = await browser.newContext({ viewport: { width: 390, height: 600 }, deviceScaleFactor: 2, isMobile: true, hasTouch: true, locale: 'en-US', timezoneId: 'Europe/Stockholm' });

{
	const p = await admin.newPage();
	await p.goto(`${SITE}/wp-login.php`);
	await p.fill('#user_login', user);
	await p.fill('#user_pass', pass);
	await Promise.all([p.waitForURL(/wp-admin/), p.click('#wp-submit')]);
	await checkScreenshotInputs(p);
	await p.close();
}

for (const s of shots) {
	if (ONLY.length && !ONLY.includes(s.id)) continue;
	const ctx = s.mobile ? phone : s.slug ? front : admin;
	const p = await ctx.newPage();
	watch(p, s.id);
	try {
		if (s.height) await p.setViewportSize({ ...ADMIN, height: s.height });
		if (s.slug) await frontend(p, s.slug);
		const clip = await s.run?.(p);
		await p.screenshot({
			path: path.join(OUT, `screenshot-${s.n}.png`),
			fullPage: Boolean(s.slug),
			clip,
			animations: 'disabled',
		});
		console.log(`screenshot-${s.n}.png  ${s.id}`);
	} catch (e) {
		problems.push(`[${s.id}] capture failed: ${e.message.split('\n')[0]}`);
		console.log(`FAILED ${s.id}: ${e.message.split('\n')[0]}`);
	}
	await p.close();
}
await browser.close();

const log = ONLY.length ? 'console-subset.txt' : 'console.txt';
fs.writeFileSync(path.join(OUT, log), problems.join('\n') + (problems.length ? '\n' : ''));
console.log(problems.length ? `${problems.length} problem(s), see output/${log}:\n` + problems.join('\n') : 'No console errors, page errors or weather card problems.');
process.exitCode = problems.length ? 1 : 0;
