// Reproducible WordPress.org screenshots for Lumiri Weather.
//
// Usage (see README.md in this folder):
//   SITE=http://lumiri-clean-install.local CREDENTIALS=/path/credentials.txt node capture.mjs
//   (or WP_USER / WP_PASS instead of CREDENTIALS)
//   ONLY=forecast,map node capture.mjs   # capture a subset
//
// Output: output/screenshot-N.png (1920x1080, mobile 780x1688) and output/console.txt.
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
const DESKTOP = { width: 1920, height: 1080 };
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

// Scroll so the bottom of an element sits just above the bottom of the viewport.
async function scrollToBottomOf(page, selector, gap = 24) {
	await page.evaluate(([sel, g]) => {
		const r = document.querySelector(sel).getBoundingClientRect();
		window.scrollTo(0, r.bottom + window.scrollY - window.innerHeight + g);
	}, [selector, gap]);
	await page.waitForTimeout(400);
}

async function mapsReady(page) {
	await page.waitForFunction(() => {
		const maps = [...document.querySelectorAll('.svv-map')];
		return maps.length && maps.every((m) => m.querySelector('canvas, .leaflet-tile-loaded, img'));
	}, null, { timeout: 30000 });
	await page.waitForTimeout(3500); // let map tiles finish loading
}

const shots = [
	// Front end (logged out, no admin bar).
	{ n: 1, id: 'forecast', front: true, run: async (p) => {
		await p.goto(`${SITE}/forecast/`, { waitUntil: 'load' });
		await assertWeather(p, 'forecast');
		// 90 % zoom (as in the browser) so the whole card fits in 1080 px.
		await p.evaluate(() => { document.documentElement.style.zoom = '0.9'; });
		await scrollTo(p, '.sv-vader', 20);
	} },
	{ n: 2, id: 'map', front: true, run: async (p) => {
		await p.goto(`${SITE}/map/`, { waitUntil: 'load' });
		await assertWeather(p, 'map');
		await mapsReady(p);
		await scrollTo(p, 'h1');
	} },
	{ n: 3, id: 'sidebar', front: true, run: async (p) => {
		await p.goto(`${SITE}/sidebar/`, { waitUntil: 'load' });
		await assertWeather(p, 'sidebar');
		await scrollTo(p, 'h1');
	} },
	{ n: 4, id: 'alerts-front', front: true, run: async (p) => {
		await p.goto(`${SITE}/alerts/`, { waitUntil: 'load' });
		await assertWeather(p, 'alerts-front');
		await scrollTo(p, 'h1');
	} },
	{ n: 5, id: 'compare', front: true, run: async (p) => {
		await p.goto(`${SITE}/compare/`, { waitUntil: 'load' });
		await assertWeather(p, 'compare');
		await scrollTo(p, 'h1');
	} },
	{ n: 6, id: 'mobile', front: true, mobile: true, run: async (p) => {
		await p.goto(`${SITE}/mobile/`, { waitUntil: 'load' });
		await assertWeather(p, 'mobile');
		await mapsReady(p);
		await scrollTo(p, '.sv-vader', 16);
	} },
	// Block editor.
	{ n: 7, id: 'block-editor', run: async (p) => {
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
	{ n: 8, id: 'shortcodes', run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader-shortcodes`, { waitUntil: 'load' });
		await p.fill('.svv-sc-preview', '[lumiri_weather place="Bergen" layout="card" map="0" forecast="daily" days="5" style_preset="lumiri"]');
		await p.dispatchEvent('.svv-sc-preview', 'input');
		await p.waitForFunction(() => /OK/.test(document.querySelector('.svv-live-status')?.textContent || ''), null, { timeout: 30000 });
		await p.frameLocator('.svv-live-frame').locator('.sv-vader').waitFor({ timeout: 30000 });
		await p.waitForTimeout(1500);
		await scrollToBottomOf(p, '.svv-live-preview');
	} },
	{ n: 9, id: 'settings', run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader`, { waitUntil: 'load' });
		await p.waitForTimeout(800);
	} },
	{ n: 10, id: 'providers', run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader`, { waitUntil: 'load' });
		await scrollTo(p, 'input[name="sv_vader_options[map_height]"]', 250);
	} },
	{ n: 11, id: 'alerts-admin', run: async (p) => {
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader-alerts`, { waitUntil: 'load' });
		await p.waitForTimeout(800);
	} },
	{ n: 12, id: 'performance', run: async (p) => {
		// Map diagnostics are reported by administrators' front-end visits.
		await p.goto(`${SITE}/map/`, { waitUntil: 'load' });
		await mapsReady(p);
		await p.goto(`${SITE}/wp-admin/admin.php?page=sv-vader-performance`, { waitUntil: 'load' });
		await p.waitForTimeout(800);
	} },
];

const browser = await chromium.launch();
const admin = await browser.newContext({ viewport: DESKTOP, locale: 'en-US', timezoneId: 'Europe/Stockholm' });
const front = await browser.newContext({ viewport: DESKTOP, locale: 'en-US', timezoneId: 'Europe/Stockholm' });
const phone = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, isMobile: true, hasTouch: true, locale: 'en-US', timezoneId: 'Europe/Stockholm' });

{
	const p = await admin.newPage();
	await p.goto(`${SITE}/wp-login.php`);
	await p.fill('#user_login', user);
	await p.fill('#user_pass', pass);
	await Promise.all([p.waitForURL(/wp-admin/), p.click('#wp-submit')]);
	await p.close();
}

for (const s of shots) {
	if (ONLY.length && !ONLY.includes(s.id)) continue;
	const ctx = s.mobile ? phone : s.front ? front : admin;
	const p = await ctx.newPage();
	watch(p, s.id);
	try {
		await s.run(p);
		await p.screenshot({ path: path.join(OUT, `screenshot-${s.n}.png`) });
		console.log(`screenshot-${s.n}.png  ${s.id}`);
	} catch (e) {
		problems.push(`[${s.id}] capture failed: ${e.message.split('\n')[0]}`);
		console.log(`FAILED ${s.id}: ${e.message.split('\n')[0]}`);
	}
	await p.close();
}
await browser.close();

fs.writeFileSync(path.join(OUT, 'console.txt'), problems.join('\n') + (problems.length ? '\n' : ''));
console.log(problems.length ? `${problems.length} problem(s), see output/console.txt:\n` + problems.join('\n') : 'No console errors, page errors or weather card problems.');
process.exitCode = problems.length ? 1 : 0;
