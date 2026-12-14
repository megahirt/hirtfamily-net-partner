<?php
// Partner with the Hirt Family — hirtfamily.net/partner/

// The ID from your Formspree dashboard (the part after /f/ in the form's endpoint).
$FORMSPREE_ID = 'xgaywbwb';

require __DIR__ . '/lib/feeds.php';

$posts = fetch_blog_posts('https://hirtfamily.net/chris/feed/', 4);
$newsletters = list_newsletters(dirname(dirname($_SERVER['SCRIPT_FILENAME'])) . '/sil/newsletters', 4);
$give_url = 'https://www.wycliffe.org/partner/hirt5';

// Impact snapshot from the SIL Language Technology dashboard. Refresh quarterly: php tools/update-impact.php
$impact = null;
$impact_file = __DIR__ . '/data/impact.json';
if (is_file($impact_file)) {
	$impact = json_decode(file_get_contents($impact_file), true);
	if (!is_array($impact) || empty($impact['trend']) || count($impact['trend']) < 2) $impact = null;
}
if ($impact) {
	$t0 = strtotime($impact['trend'][0]['date']);
	$t1 = strtotime(end($impact['trend'])['date']);
	$ymax = ceil(max(array_column($impact['trend'], 'installs')) / 25e6) * 25e6;
	$pts = [];
	foreach ($impact['trend'] as $p) {
		$x = (strtotime($p['date']) - $t0) / ($t1 - $t0) * 1000;
		$y = 300 * (1 - $p['installs'] / $ymax);
		$pts[] = round($x, 1) . ',' . round($y, 1);
	}
	$impact_line = 'M' . implode(' L', $pts);
	$impact_area = $impact_line . ' L1000,300 L0,300 Z';
	$impact_years = [];
	for ($yr = (int) date('Y', $t0); $yr <= (int) date('Y', $t1); $yr += 2) {
		$impact_years[$yr] = (strtotime("$yr-01-01") - $t0) / ($t1 - $t0) * 100;
	}
	$impact_grid = [];
	for ($v = 25e6; $v <= $ymax; $v += 25e6) $impact_grid[(int) ($v / 1e6)] = 100 * (1 - $v / $ymax);
	$impact_asof = DateTime::createFromFormat('!Y-m', $impact['asOf']);
	$impact_asof = $impact_asof ? $impact_asof->format('F Y') : $impact['asOf'];
	$impact_fonts = number_format($impact['fontViews'] / 1e9, 1) . ' billion';
	$impact_js = [
		't0' => $t0 * 1000, 't1' => $t1 * 1000,
		'points' => array_map(function ($p) { return [strtotime($p['date']) * 1000, $p['installs']]; }, $impact['trend']),
	];
}
$quotes = [
	['The SAB app has allowed us to get the Dzongkha Bible into the hands of hundreds of monthly users in Bhutan!', 'Scripture App Builder user'],
	['Many of the translators have never touched a computer before Bible translation and started with Paratext before exploring other programs. They even learnt to type through Paratext.', 'Paratext user'],
	['The Plains Cree keyboards in Keyman are what allow me to write in syllabics — I’m not aware of a single other way to do that.', 'Keyman user'],
	['Seeing Scripture come to life in a community’s heart language — and witnessing their joy when they read it fluently for the first time — reminds us daily why this work matters.', 'Survey respondent'],
];

// Thailand gallery: the photos in images/thailand/ listed below, in this order, with their captions.
// Other Thailand photos sit beside text elsewhere on the page (images/photos/).
$thailand_captions = [
	'01-village-visit.jpg' => 'A village visit, back when our kids were little',
	'02-rebecca-at-the-market.jpg' => 'Rebecca at the local market in strawberry season',
	'06-samoeng.jpg' => 'At the top of the climb to Samoeng, about an hour outside of Chiang Mai',
	'07-lily-pond.jpg' => 'Giant water lilies',
];
// Only the photos listed above are shown, so stray files left on the server don't appear.
$thailand = [];
foreach ($thailand_captions as $name => $caption) {
	if (is_file(__DIR__ . '/images/thailand/' . $name)) $thailand[] = ['images/thailand/' . $name, $caption];
}

// Partner logos (images/wycliffe-logo.png, images/sil-logo.png), shown in the hero byline.
$logos = [];
foreach ([
	['wycliffe-logo', 'Wycliffe Bible Translators', 'https://www.wycliffe.org/'],
	['sil-logo', 'SIL Global', 'https://www.sil.org/'],
] as $l) {
	foreach (['svg', 'png'] as $ext) {
		if (is_file(__DIR__ . "/images/{$l[0]}.$ext")) { $logos[] = ["images/{$l[0]}.$ext", $l[1], $l[2]]; break; }
	}
}

// Organizations that use these tools (sources: SIL App Catalogue, Paratext Alliance).
// Drop a logo at images/orgs/<slug>.svg or .png and it replaces the name.
// Wycliffe and SIL reuse the hero logos in images/.
$orgs = [];
foreach ([
	['../wycliffe-logo', 'Wycliffe Bible Translators'],
	['../sil-logo', 'SIL Global'],
	['faith-comes-by-hearing', 'Faith Comes By Hearing'],
	['biblica', 'Biblica'],
	['united-bible-societies', 'United Bible Societies'],
	['seed-company', 'Seed Company'],
	['pioneer-bible-translators', 'Pioneer Bible Translators'],
	['bible-league', 'Bible League International'],
	['cru', 'Cru'],
	['om', 'OM'],
] as $o) {
	$img = '';
	foreach (['svg', 'png'] as $ext) {
		if (is_file(__DIR__ . "/images/orgs/{$o[0]}.$ext")) { $img = "images/orgs/{$o[0]}.$ext"; break; }
	}
	$orgs[] = [$o[1], $img];
}
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="robots" content="noindex" />
	<title>Partner with the Hirt Family</title>
	<meta name="description" content="Chris and Rebecca Hirt serve with Wycliffe Bible Translators and SIL Global, enabling Bible translation around the world." />
	<link rel="preload" href="fonts/petrona-latin.woff2" as="font" type="font/woff2" crossorigin />
	<link rel="preload" href="fonts/atkinson-hyperlegible-next-latin.woff2" as="font" type="font/woff2" crossorigin />
	<style>
		/* Fonts: Petrona (headings) and Atkinson Hyperlegible Next (text), self-hosted variable fonts. */
		@font-face { font-family: "Petrona"; font-style: normal; font-weight: 100 900; font-display: swap;
			src: url("fonts/petrona-latin.woff2") format("woff2");
			unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
		@font-face { font-family: "Petrona"; font-style: normal; font-weight: 100 900; font-display: swap;
			src: url("fonts/petrona-latin-ext.woff2") format("woff2");
			unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }
		@font-face { font-family: "Petrona"; font-style: italic; font-weight: 100 900; font-display: swap;
			src: url("fonts/petrona-italic-latin.woff2") format("woff2");
			unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
		@font-face { font-family: "Petrona"; font-style: italic; font-weight: 100 900; font-display: swap;
			src: url("fonts/petrona-italic-latin-ext.woff2") format("woff2");
			unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }
		@font-face { font-family: "Atkinson Hyperlegible Next"; font-style: normal; font-weight: 200 800; font-display: swap;
			src: url("fonts/atkinson-hyperlegible-next-latin.woff2") format("woff2");
			unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD; }
		@font-face { font-family: "Atkinson Hyperlegible Next"; font-style: normal; font-weight: 200 800; font-display: swap;
			src: url("fonts/atkinson-hyperlegible-next-latin-ext.woff2") format("woff2");
			unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF; }

		/* Palette: white page, sage bands, the newsletter's deep green, and harvest gold for voice. */
		:root {
			--bg: #ffffff;
			--band: #edf2ee;
			--surface: #ffffff;
			--ink: #1b2420;
			--muted: #4f5b55;
			--line: #d5ded8;
			--green: #2a5a49;
			--green-ink: #ffffff;
			--gold: #7a5a14;
			--gold-ink: #ffffff;
			--gold-soft: #f7f1e3;
			--gold-line: #eadfc4;
			--radius: 12px;
			--shadow: 0 2px 4px rgba(20, 40, 32, .05), 0 12px 28px -8px rgba(20, 40, 32, .12);
			--serif: "Petrona", Georgia, serif;
			--sans: "Atkinson Hyperlegible Next", system-ui, sans-serif;
			color-scheme: light;
		}
		@media (prefers-color-scheme: dark) {
			:root {
				--bg: #111614;
				--band: #18201c;
				--surface: #1c2420;
				--ink: #e6ece8;
				--muted: #a4b0aa;
				--line: #2c3632;
				--green: #8fc7b1;
				--green-ink: #0e1f18;
				--gold: #e0c27a;
				--gold-ink: #241a05;
				--gold-soft: #262014;
				--gold-line: #3d3420;
				--shadow: 0 2px 4px rgba(0, 0, 0, .3), 0 12px 28px -8px rgba(0, 0, 0, .45);
				color-scheme: dark;
			}
		}

		*, *::before, *::after { box-sizing: border-box; }
		html { scroll-behavior: smooth; scroll-padding-top: 76px; scrollbar-color: var(--line) var(--bg); }
		@media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
		body {
			margin: 0; background: var(--bg); color: var(--ink);
			font: 18px/1.6 var(--sans); -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility;
			caret-color: var(--green);
		}
		::selection { background: var(--gold); color: var(--gold-ink); }
		:focus-visible { outline: 3px solid var(--green); outline-offset: 3px; border-radius: 4px; }
		img { max-width: 100%; display: block; }
		a { color: var(--green); text-decoration-thickness: 1px; text-underline-offset: .2em; }
		a:hover { text-decoration-thickness: 2px; }
		h1, h2, h3 { font-family: var(--serif); font-weight: 600; line-height: 1.1; margin: 0 0 .45em; letter-spacing: -.015em; text-wrap: balance; }
		h1 { font-size: clamp(2.7rem, 6.4vw, 4.6rem); font-weight: 650; letter-spacing: -.025em; }
		h1 em { font-style: normal; color: var(--gold); }
		h2 em { font-style: italic; font-weight: 500; color: var(--gold); }
		h2 { font-size: clamp(2rem, 4.2vw, 2.9rem); }
		h3 { font-size: 1.45rem; }
		p { margin: 0 0 1em; }
		.wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }
		section { padding: clamp(58px, 8.1vw, 100px) 0; }
		.lead { font-size: 1.2rem; color: var(--muted); max-width: 44ch; text-wrap: pretty; }
		.muted { color: var(--muted); }
		.prose { max-width: 62ch; }

		.btn {
			display: inline-flex; align-items: center; gap: .5em; padding: .72em 1.35em; border-radius: 999px;
			font: 600 1rem var(--sans); text-decoration: none; cursor: pointer; border: 2px solid var(--green);
			background: var(--green); color: var(--green-ink);
			transition: transform .2s cubic-bezier(.16, 1, .3, 1), box-shadow .2s cubic-bezier(.16, 1, .3, 1);
		}
		.btn:hover { transform: translateY(-1px); box-shadow: 0 6px 16px -6px color-mix(in srgb, var(--green) 60%, transparent); }
		.btn:active { transform: translateY(0); box-shadow: none; }
		.btn.ghost { background: transparent; color: var(--green); }
		.btn[disabled] { opacity: .6; cursor: wait; transform: none; box-shadow: none; }
		.actions { display: flex; flex-wrap: wrap; gap: 12px; }

		/* Header */
		.site-header {
			position: sticky; top: 0; z-index: 10; background: color-mix(in srgb, var(--bg) 90%, transparent);
			backdrop-filter: saturate(1.2) blur(10px); border-bottom: 1px solid var(--line);
		}
		.site-header .wrap { display: flex; align-items: center; justify-content: space-between; height: 64px; gap: 16px; }
		.brand { font-family: var(--serif); font-weight: 650; font-size: 1.3rem; color: var(--ink); text-decoration: none; white-space: nowrap; letter-spacing: -.01em; }
		.site-header nav { display: flex; align-items: center; gap: 24px; font-size: .95rem; }
		.site-header nav a:not(.btn) { color: var(--muted); text-decoration: none; }
		.site-header nav a:not(.btn):hover { color: var(--ink); }
		.site-header .btn { padding: .45em 1.1em; font-size: .92rem; }
		@media (max-width: 760px) { .site-header nav a:not(.btn) { display: none; } }

		/* Hero */
		.hero { padding-top: clamp(40px, 6vw, 80px); }
		.hero .wrap { display: grid; grid-template-columns: 1.15fr .85fr; gap: clamp(32px, 5vw, 64px); align-items: center; }
		.hero-photo { position: relative; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); aspect-ratio: 4 / 5; max-height: 640px; margin-left: auto; width: 100%; background: var(--band); }
		.hero-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
		.byline p { margin: 0; }
		.byline { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 28px; }
		.byline .logos { margin-bottom: 0; }
		.byline .since { padding-left: 28px; border-left: 1px solid var(--line); font-family: var(--serif); font-size: clamp(1.15rem, 2vw, 1.35rem); font-weight: 500; color: var(--ink); white-space: nowrap; }
		@media (max-width: 420px) { .byline .since { padding-left: 0; border-left: 0; } }
		.byline { margin: 1.5em 0 2em; padding-top: 1.1em; border-top: 1px solid var(--line); color: var(--muted); font-size: .98rem; line-height: 1.5; }
		@media (max-width: 880px) {
			.hero .wrap { grid-template-columns: 1fr; }
			.hero-photo { order: -1; aspect-ratio: 1 / 1; max-height: none; }
			.hero-photo img { object-position: center 55%; }
		}

		/* What we do: alternating photo and text rows */
		.what { background: var(--band); }
		.what > .wrap > .prose { margin-bottom: clamp(40px, 6vw, 64px); }
		.person { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(28px, 5vw, 64px); align-items: center; }
		.person + .person { margin-top: clamp(48px, 7vw, 80px); }
		.person:nth-of-type(even) .person-photo { order: 2; }
		.person-photo { position: relative; aspect-ratio: 4 / 3; border-radius: var(--radius); overflow: hidden; background: var(--line); box-shadow: var(--shadow); }
		.person-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
		.person-photo.top img { object-position: center 15%; }
		.person h3 { font-size: clamp(1.7rem, 3vw, 2.1rem); margin-bottom: .15em; }
		.role { color: var(--gold); font-family: var(--serif); font-style: italic; font-size: 1.2rem; margin-bottom: .9em; }
		.person .quote { font-family: var(--serif); font-style: italic; font-size: 1.15rem; color: var(--muted); }
		.tools { color: var(--muted); font-size: .95rem; }
		.tools a { color: var(--ink); font-weight: 600; text-decoration-color: var(--green); }
		.tools a:hover { color: var(--green); }
		@media (max-width: 760px) {
			.person { grid-template-columns: 1fr; }
			.person:nth-of-type(even) .person-photo { order: 0; }
		}

		/* Photos beside text */
		.side-photo { margin: 0; }
		.side-photo .frame { position: relative; aspect-ratio: 3 / 2; border-radius: var(--radius); overflow: hidden; background: var(--line); box-shadow: var(--shadow); }
		.side-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
		.side-photo figcaption { margin-top: .7em; color: var(--muted); font-size: .92rem; }
		.why .side-photo, .impact .side-photo { margin-bottom: 28px; }
		.side-photo.natural .frame { aspect-ratio: 1400 / 852; }

		/* 2 Corinthians 3:2-3, closing Two roles */
		.letter { margin: clamp(64px, 9vw, 104px) auto 0; max-width: 40ch; text-align: center; }
		.letter blockquote { margin: 0; font-family: var(--serif); font-size: clamp(1.3rem, 2.4vw, 1.65rem); font-weight: 500; line-height: 1.45; text-wrap: balance; }
		.letter blockquote em { color: var(--gold); }
		.letter figcaption { margin-top: 1em; color: var(--muted); font-size: .92rem; }

		/* Why */
		.why .wrap { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(32px, 5vw, 64px); align-items: start; }
		figure.voice { margin: 0 0 20px; padding: 28px 30px 24px; background: var(--gold-soft); border: 1px solid var(--gold-line); border-radius: var(--radius); }
		figure.voice blockquote { margin: 0; font-family: var(--serif); font-size: 1.3rem; line-height: 1.4; }
		figure.voice blockquote::before { content: "\201C"; display: block; font-size: 3.4rem; line-height: .6; height: .35em; color: var(--gold); }
		figure.voice figcaption { color: var(--muted); font-size: .92rem; margin-top: .9em; }
		.verse { margin: 2em 0 0; }
		.verse blockquote { margin: 0; font-family: var(--serif); font-size: 1.35rem; font-weight: 500; line-height: 1.4; text-wrap: balance; }
		.verse blockquote em { color: var(--gold); }
		.verse figcaption { margin-top: .6em; color: var(--muted); font-size: .92rem; }
		@media (max-width: 880px) { .why .wrap { grid-template-columns: 1fr; } }

		/* Impact */
		.impact { border-top: 1px solid var(--line); }
		.impact-grid { display: grid; grid-template-columns: 1.7fr 1fr; gap: clamp(32px, 5vw, 56px); align-items: start; margin-top: 40px; }
		.readout { display: flex; flex-wrap: wrap; align-items: baseline; gap: 4px 16px; margin-bottom: 18px; }
		.readout output { font-family: var(--serif); font-weight: 650; font-size: clamp(2.6rem, 7vw, 4.4rem); line-height: 1; letter-spacing: -.02em; font-variant-numeric: tabular-nums lining-nums; color: var(--green); }
		.readout span { color: var(--muted); font-size: 1rem; }
		.chart { position: relative; height: clamp(200px, 30vw, 300px); margin: 0 0 32px 34px; touch-action: pan-y; cursor: crosshair; border-radius: 4px; }
		.chart:focus-visible { outline-offset: 8px; }
		.chart svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
		.chart .plot { transition: none; }
		.chart .gridline { position: absolute; left: 0; right: 0; border-top: 1px dashed var(--line); }
		.chart .gridline span { position: absolute; right: 100%; top: -.7em; margin-right: 8px; font-size: .78rem; color: var(--muted); font-variant-numeric: tabular-nums; }
		.chart .year { position: absolute; top: 100%; margin-top: 8px; font-size: .82rem; color: var(--muted); transform: translateX(-50%); font-variant-numeric: tabular-nums; }
		.chart .baseline { position: absolute; left: 0; right: 0; bottom: 0; border-top: 1px solid var(--muted); opacity: .5; }
		.chart .dot { position: absolute; width: 14px; height: 14px; margin: -7px 0 0 -7px; border-radius: 50%; background: var(--green); box-shadow: 0 0 0 4px var(--bg), 0 2px 6px rgba(0,0,0,.25); pointer-events: none; }
		.chart .rule { position: absolute; top: 0; bottom: 0; width: 0; border-left: 1px solid var(--green); opacity: 0; pointer-events: none; transition: opacity .2s; }
		.chart.scrubbing .rule { opacity: .5; }
		.chart-hint { font-size: .88rem; color: var(--muted); margin: 0; }
		.facts { list-style: none; margin: 28px 0 0; padding: 0; border-top: 1px solid var(--line); }
		.facts li { padding: 14px 0; border-bottom: 1px solid var(--line); color: var(--muted); }
		.facts strong { font-family: var(--serif); font-size: 1.5rem; font-weight: 650; color: var(--ink); margin-right: .3em; font-variant-numeric: lining-nums; }
		.voices { position: relative; }
		.voices figure.voice { transition: opacity .6s cubic-bezier(.16, 1, .3, 1); }
		.voices.rotating { display: grid; }
		.voices.rotating figure.voice { grid-area: 1 / 1; margin: 0; opacity: 0; visibility: hidden; }
		.voices.rotating figure.voice.on { opacity: 1; visibility: visible; }
		.dots { display: flex; gap: 6px; margin-top: 4px; }
		.dots button { width: 28px; height: 28px; padding: 0; border: 0; background: none; cursor: pointer; display: grid; place-items: center; }
		.dots button::before { content: ""; width: 9px; height: 9px; border-radius: 50%; background: var(--gold-line); transition: background .2s, transform .2s; }
		.dots button[aria-current="true"]::before { background: var(--gold); transform: scale(1.2); }
		.source { font-size: .85rem; color: var(--muted); margin-top: 28px; }
		.used-by { margin-top: clamp(40px, 6vw, 64px); padding-top: 28px; border-top: 1px solid var(--line); text-align: center; }
		.used-by p { margin: 0 0 18px; color: var(--muted); font-size: .9rem; letter-spacing: .02em; }
		.used-by ul { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 14px clamp(24px, 4vw, 44px); }
		.used-by li { font-family: var(--serif); font-size: clamp(1.05rem, 1.8vw, 1.3rem); font-weight: 500; color: var(--ink); white-space: nowrap; }
		.used-by img { display: block; height: 36px; width: auto; max-width: 160px; object-fit: contain; }
		.used-by img[src$="wycliffe-logo.svg"] { filter: brightness(0); opacity: .85; }
		@media (prefers-color-scheme: dark) { .used-by img[src$="wycliffe-logo.svg"] { filter: none; opacity: 1; } }
		@media (max-width: 880px) { .impact-grid { grid-template-columns: 1fr; } }

		/* Partner */
		.partner { background: var(--band); }
		.partner-head { display: grid; grid-template-columns: 1.15fr 1fr; gap: clamp(28px, 5vw, 56px); align-items: center; }
		@media (max-width: 880px) { .partner-head { grid-template-columns: 1fr; } }
		.give {
			display: grid; grid-template-columns: 1.1fr 1fr; gap: clamp(24px, 4vw, 48px); align-items: center;
			background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); padding: clamp(24px, 4vw, 36px); box-shadow: var(--shadow);
		}
		.check { border-left: 1px solid var(--line); padding-left: clamp(24px, 4vw, 48px); font-size: .96rem; color: var(--muted); }
		@media (max-width: 760px) {
			.give { grid-template-columns: 1fr; }
			.check { border-left: 0; padding-left: 0; border-top: 1px solid var(--line); padding-top: 18px; }
		}
		.give-row { display: grid; grid-template-columns: 1fr 300px; gap: 24px; align-items: stretch; margin-top: clamp(40px, 6vw, 64px); }
		.budget { background: var(--gold-soft); border: 1px solid var(--gold-line); border-radius: var(--radius); padding: 24px 26px; font-size: .9rem; line-height: 1.55; color: var(--muted); }
		.budget h3 { font-size: 1.15rem; color: var(--ink); margin-bottom: .6em; }
		.budget p { margin: 0 0 .8em; }
		.budget p:last-child { margin-bottom: 0; color: var(--ink); }
		@media (max-width: 1000px) { .give-row { grid-template-columns: 1fr; } }
		.check address { font-style: normal; font-weight: 600; color: var(--ink); margin: .25em 0 .75em; }
		.prayer { list-style: none; padding: 0; margin: 0; }
		.prayer li { padding: 14px 0; border-bottom: 1px solid var(--line); }
		.prayer li:first-child { padding-top: 0; }
		.prayer li:last-child { border-bottom: 0; }
		.pray { background: var(--band); }
		.pray .wrap { display: grid; grid-template-columns: 1fr 1.4fr; gap: clamp(28px, 5vw, 64px); align-items: start; }
		@media (max-width: 880px) { .pray .wrap { grid-template-columns: 1fr; } }

		/* Join */
		.join .box {
			display: grid; grid-template-columns: 1fr; gap: 28px; justify-items: start;
			background: var(--green); color: var(--green-ink); border-radius: var(--radius); padding: clamp(32px, 5vw, 56px);
		}
		.join h2 { color: inherit; }
		.join h2 em { color: inherit; }
		.join p { margin: 0; max-width: 58ch; color: color-mix(in srgb, var(--green-ink) 88%, var(--green)); }
		.join .btn { background: var(--green-ink); color: var(--green); border-color: var(--green-ink); }
		.join .wrap { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(24px, 4vw, 40px); align-items: stretch; }
		/* The photo matches the green box's size; its caption sits on the photo. */
		.join .side-photo { position: relative; }
		.join .side-photo .frame { aspect-ratio: auto; height: 100%; min-height: 280px; }
		.join .side-photo figcaption {
			position: absolute; left: 0; right: 0; bottom: 0; margin: 0; padding: 40px 20px 16px; color: #fff; font-size: .95rem;
			border-radius: 0 0 var(--radius) var(--radius); background: linear-gradient(to top, rgba(10, 16, 13, .72), rgba(10, 16, 13, 0));
		}
		@media (max-width: 880px) {
			.join .wrap { grid-template-columns: 1fr; }
			.join .side-photo .frame { aspect-ratio: 3 / 2; height: auto; min-height: 0; }
		}

		/* Thailand */
		.thailand { background: var(--band); }
		.thailand .wrap { display: grid; grid-template-columns: .8fr 1.2fr; gap: clamp(32px, 5vw, 64px); align-items: center; }
		.gallery { position: relative; }
		.slides { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; }
		.slides.photos { border-radius: var(--radius); box-shadow: var(--shadow); background: var(--line); }
		.slides::-webkit-scrollbar { display: none; }
		@media (prefers-reduced-motion: reduce) { .slides { scroll-behavior: auto; } }
		.slides > figure { flex: 0 0 100%; margin: 0; scroll-snap-align: start; }
		.slides.photos figure { position: relative; aspect-ratio: 3 / 2; }
		.slides img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
		.slides.photos figcaption {
			position: absolute; left: 0; right: 0; bottom: 0; padding: 40px 20px 16px; color: #fff; font-size: .95rem;
			background: linear-gradient(to top, rgba(10, 16, 13, .72), rgba(10, 16, 13, 0));
		}
		.gallery-nav { display: flex; align-items: center; justify-content: space-between; margin-top: 14px; }
		.gallery-nav[hidden] { display: none; }
		.gallery-count { color: var(--muted); font-size: .92rem; font-variant-numeric: tabular-nums; }
		.gallery-buttons { display: flex; gap: 10px; }
		.slides.photos:focus-visible { outline: 3px solid var(--green); outline-offset: 3px; }
		.gallery-buttons button {
			width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--line); background: var(--surface); color: var(--ink);
			display: grid; place-items: center; cursor: pointer; transition: border-color .15s, color .15s;
		}
		.gallery-buttons button:hover { border-color: var(--green); color: var(--green); }
		.gallery-buttons button[disabled] { opacity: .4; cursor: default; border-color: var(--line); color: var(--ink); }
		@media (max-width: 880px) { .thailand .wrap { grid-template-columns: 1fr; } }

		/* Story and newsletters */
		.section-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: end; gap: 16px 32px; margin-bottom: 36px; }
		.section-head p { margin: 0; max-width: 54ch; }
		.grid4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
		@media (max-width: 920px) { .grid4 { grid-template-columns: repeat(2, 1fr); } }
		@media (max-width: 480px) { .grid4 { grid-template-columns: 1fr; } }
		.post, .issue { color: inherit; text-decoration: none; display: block; }
		.post .thumb, .issue .cover { position: relative; overflow: hidden; background: var(--band); margin-bottom: 12px; }
		.post .thumb { aspect-ratio: 16 / 10; border-radius: 10px; }
		.post .thumb img, .issue .cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .5s cubic-bezier(.16, 1, .3, 1); }
		.post .thumb.empty::after { content: ""; position: absolute; inset: 30%; background: var(--line); border-radius: 50%; }
		.post:hover img, .issue:hover img { transform: scale(1.04); }
		.post h3 { font-size: 1.15rem; margin: 0 0 .2em; }
		.post:hover h3, .issue:hover span { text-decoration: underline; text-underline-offset: .2em; text-decoration-thickness: 1px; }
		.post time { color: var(--muted); font-size: .92rem; }
		.newsletters { border-top: 1px solid var(--line); }
		.issue .cover { aspect-ratio: 3 / 4; border-radius: 8px; border: 1px solid var(--line); }
		.issue .cover img { object-position: top; }
		.issue span { font-weight: 600; }

		/* Sign-up */
		.signup { background: var(--band); }
		.signup .wrap { display: grid; grid-template-columns: 1.2fr 1fr; gap: clamp(32px, 5vw, 64px); align-items: center; }
		@media (max-width: 880px) { .signup .wrap { grid-template-columns: 1fr; } }
		form .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
		@media (max-width: 560px) { form .row { grid-template-columns: 1fr; } }
		label { display: block; font-size: .92rem; font-weight: 600; margin-bottom: 6px; }
		input, textarea {
			width: 100%; font: inherit; color: var(--ink); background: var(--surface); border: 1px solid var(--line);
			border-radius: 10px; padding: .7em .9em; transition: border-color .15s;
		}
		input:hover, textarea:hover { border-color: color-mix(in srgb, var(--green) 40%, var(--line)); }
		input:focus-visible, textarea:focus-visible { outline: 3px solid var(--green); outline-offset: 1px; border-color: transparent; border-radius: 10px; }
		::placeholder { color: var(--muted); opacity: 1; }
		textarea { min-height: 128px; resize: vertical; margin-bottom: 18px; }
		.hp { position: absolute; left: -9999px; }
		.form-msg { margin-top: 18px; padding: 14px 18px; border-radius: 10px; border: 1px solid; }
		.form-msg.ok { background: var(--surface); border-color: var(--green); color: var(--ink); }
		.form-msg.err { background: #fdf0ee; border-color: #d9a59c; color: #7d2618; }
		@media (prefers-color-scheme: dark) { .form-msg.err { background: #331c18; border-color: #6e3a31; color: #f3bdb2; } }

		/* Featured verse */
		.verse-band { text-align: center; padding: clamp(65px, 9vw, 108px) 0; }
		.verse-band blockquote { margin: 0 auto; max-width: 30ch; font-family: var(--serif); font-size: clamp(1.6rem, 3.6vw, 2.5rem); font-weight: 500; line-height: 1.3; letter-spacing: -.01em; text-wrap: balance; }
		.verse-band blockquote em { color: var(--gold); }
		.verse-band cite { display: block; margin-top: 1.4em; font-style: normal; color: var(--muted); font-size: .95rem; letter-spacing: .02em; }

		footer.site { padding: 40px 0 48px; border-top: 1px solid var(--line); color: var(--muted); font-size: .92rem; }
		footer.site .wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; }
		.logos { display: flex; align-items: center; gap: 24px; margin-bottom: 14px; }
		.logos a { display: block; }
		.logos img { height: 34px; width: auto; }
		/* The Wycliffe logo file is white: show it in ink on light backgrounds. */
		.logo-wycliffe-logo img { height: 30px; filter: brightness(0); opacity: .85; }
		.give h3 { font-size: clamp(2rem, 4.2vw, 2.9rem); }
		#give { scroll-margin-top: 20px; }
		.give-action { display: flex; align-items: center; flex-wrap: wrap; gap: 16px clamp(20px, 3vw, 32px); }
		.give-logo { display: block; height: 48px; width: auto; filter: brightness(0); opacity: .85; }
		@media (prefers-color-scheme: dark) { .logo-wycliffe-logo img, .give-logo { filter: none; opacity: 1; } }
	</style>
</head>
<body>

<header class="site-header">
	<div class="wrap">
		<a class="brand" href="#top">The Hirt Family</a>
		<nav aria-label="Sections">
			<a href="#what">What we do</a>
			<a href="#story">Our story</a>
			<a href="#newsletters">Newsletters</a>
			<a class="btn" href="#give">Partner with us</a>
		</nav>
	</div>
</header>

<main id="top">

	<section class="hero">
		<div class="wrap">
			<div>
				<h1>God&rsquo;s Word for <em>every</em> language.</h1>
				<p class="lead">We&rsquo;re Chris and Rebecca Hirt. Our shared passion is seeing lives transformed by access to the Gospel. Through counseling and language technology, we work to make God&rsquo;s truth accessible and its impact far-reaching.</p>
				<div class="byline">
					<?php if ($logos): ?>
					<div class="logos">
						<?php foreach ($logos as $l): ?>
						<a href="<?= h($l[2]) ?>" class="logo-<?= h(pathinfo($l[0], PATHINFO_FILENAME)) ?>"><img src="<?= h($l[0]) ?>" alt="<?= h($l[1]) ?>" /></a>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
					<p class="since">Serving since 2008</p>
				</div>
				<div class="actions">
					<a class="btn" href="#give">Partner with us</a>
					<a class="btn ghost" href="#what">What we do</a>
				</div>
			</div>
			<div class="hero-photo">
				<img src="images/hero.jpg" alt="The Hirt family: Chris, Rebecca and their three kids, Luis, Lucas and Emalene, in and around a red truck taxi" />
			</div>
		</div>
	</section>

	<section class="what" id="what">
		<div class="wrap">
			<div class="prose">
				<h2>Two roles, <em>one mission</em></h2>
			</div>

			<article class="person">
				<div class="person-photo"><img src="images/chris-desk.jpg" alt="Chris at his desk on a video call with his team" loading="lazy" /></div>
				<div>
					<h3>Chris</h3>
					<div class="role">Director of Language Technology</div>
					<p>Chris leads a global team of more than 80 people on six continents who build the software behind Bible translation and language development: tools that help translators work faster and put Scripture into people&rsquo;s hands in print, on phones and in audio.</p>
					<p class="quote">&ldquo;Almost every meeting I have begins with prayer. We depend on God for every day&rsquo;s work.&rdquo;</p>
					<p class="tools">The team&rsquo;s tools include <a href="https://paratext.org/">Paratext</a>, <a href="https://bloomlibrary.org/">Bloom</a>, <a href="https://software.sil.org/scriptureappbuilder/">Scripture App Builder</a>, and <a href="https://software.sil.org/fonts/">fonts</a> and <a href="https://keyman.com/">keyboards</a> for the world&rsquo;s writing systems.</p>
				</div>
			</article>

			<article class="person">
				<div class="person-photo"><img src="images/rebecca.jpg" alt="Rebecca Hirt" loading="lazy" /></div>
				<div>
					<h3>Rebecca</h3>
					<div class="role">Counselor &amp; consultant</div>
					<p>Rebecca is a licensed professional counselor who cares for missionaries serving in cross-cultural ministry, and a consultant to the administrators who lead them.</p>
					<p>Healthy people make for healthy teams, and healthy teams make for lasting work.</p>
				</div>
			</article>

			<figure class="letter">
				<blockquote>&ldquo;Your very lives are a letter that anyone can read by just looking at you. Christ himself wrote it&mdash;not with ink, but with God&rsquo;s living Spirit; not chiseled into stone, but <em>carved into human lives</em>&mdash;and we publish it.&rdquo;</blockquote>
				<figcaption>2 Corinthians 3:2&ndash;3 (The Message)</figcaption>
			</figure>
		</div>
	</section>

	<section class="why" id="why">
		<div class="wrap">
			<div class="prose">
				<h2>The work isn&rsquo;t finished, and <em>the doors are wide open</em></h2>
				<p>Thousands of languages still don&rsquo;t have God&rsquo;s Word in a form their speakers can understand. Technology is changing fast, and that opens new ways to reach people: Scripture on mobile phones, audio Bibles for oral communities, early reader books that build literacy, and fonts that let a language be printed for the first time.</p>
				<p>Our goal is to glorify God through lives changed by the Gospel in the languages of minority peoples. It takes a team, and the Holy Spirit, to accomplish this great task.</p>
				<figure class="verse">
					<blockquote>&ldquo;The grass withers, the flower fades, but the word of our God <em>will stand forever</em>.&rdquo;</blockquote>
					<figcaption>Isaiah 40:8 (ESV)</figcaption>
				</figure>
			</div>
			<div>
				<figure class="side-photo">
					<div class="frame"><img src="images/photos/bible-app.jpg" alt="Chris installing a Bible app on people’s phones in Thailand" loading="lazy" /></div>
					<figcaption>Chris installing a Bible app onto people&rsquo;s phones in Thailand</figcaption>
				</figure>
				<div class="voices">
					<figure class="voice on">
						<blockquote>Praising God for your team who work on fonts. Many languages in India are blessed through the fonts you developed, and now the Word is printed in many languages.</blockquote>
						<figcaption>A note to the Language Technology team</figcaption>
					</figure>
					<figure class="voice">
						<blockquote>Bloom has got to be the largest library of minority language materials in human history.</blockquote>
						<figcaption>On the early reader books made with Bloom, from Chris&rsquo;s team</figcaption>
					</figure>
				</div>
				<div class="dots" hidden></div>
			</div>
		</div>
	</section>

	<?php if ($impact): ?>
	<section class="impact" id="impact">
		<div class="wrap">
			<div class="prose">
				<h2>Tools in the hands <em>of millions</em></h2>
				<p class="lead">Chris&rsquo;s team builds the software. Here&rsquo;s a glimpse of where it goes.</p>
			</div>
			<div class="impact-grid">
				<div>
					<div class="readout">
						<output id="impact-value"><?= number_format($impact['scriptureInstalls']) ?></output>
						<span id="impact-label">Scripture app installs, as of <?= h($impact_asof) ?></span>
					</div>
					<div class="chart" id="impact-chart" tabindex="0" role="img"
						aria-label="Line chart: installs of Scripture apps made with Scripture App Builder grew from <?= number_format($impact['trend'][0]['installs']) ?> in <?= date('Y', $t0) ?> to <?= number_format($impact['scriptureInstalls']) ?> in <?= h($impact_asof) ?>.">
						<?php foreach ($impact_grid as $m => $top): ?>
						<div class="gridline" style="top:<?= round($top, 2) ?>%"><span><?= $m ?>M</span></div>
						<?php endforeach; ?>
						<div class="baseline"></div>
						<svg viewBox="0 0 1000 300" preserveAspectRatio="none" aria-hidden="true">
							<defs>
								<linearGradient id="impact-fill" x1="0" y1="0" x2="0" y2="1">
									<stop offset="0" stop-color="var(--green)" stop-opacity=".28" />
									<stop offset="1" stop-color="var(--green)" stop-opacity="0" />
								</linearGradient>
							</defs>
							<g class="plot">
								<path d="<?= $impact_area ?>" fill="url(#impact-fill)" />
								<path d="<?= $impact_line ?>" fill="none" stroke="var(--green)" stroke-width="3" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
							</g>
						</svg>
						<?php foreach ($impact_years as $yr => $left): ?>
						<span class="year" style="left:<?= round($left, 2) ?>%"><?= $yr ?></span>
						<?php endforeach; ?>
						<div class="rule"></div>
						<div class="dot" style="left:100%;top:<?= round(100 * (1 - $impact['scriptureInstalls'] / $ymax), 2) ?>%"></div>
					</div>
					<p class="chart-hint">Slide across the chart to travel through the years.</p>
					<ul class="facts">
						<li><strong><?= number_format($impact['appLanguages']) ?></strong> languages with Scripture, dictionary or reading apps</li>
						<li><strong><?= h($impact_fonts) ?></strong> views of SIL fonts on Google Fonts</li>
						<li><strong><?= number_format($impact['keymanLanguages']) ?></strong> languages with Keyman keyboards</li>
					</ul>
				</div>
				<div>
					<figure class="side-photo">
						<div class="frame"><img src="images/photos/scripture-app.jpg" alt="A hand holding a phone showing a Scripture app in a local language, with audio playback controls" loading="lazy" /></div>
						<figcaption>Scripture in a local language, with audio, on a phone</figcaption>
					</figure>
					<div class="voices">
						<?php foreach ($quotes as $i => $q): ?>
						<figure class="voice<?= $i === 0 ? ' on' : '' ?>">
							<blockquote><?= h($q[0]) ?></blockquote>
							<figcaption><?= h($q[1]) ?>, 2026 Impact Survey</figcaption>
						</figure>
						<?php endforeach; ?>
					</div>
					<div class="dots" hidden></div>
				</div>
			</div>
			<div class="used-by">
				<p>Organizations using our tools</p>
				<ul>
					<?php foreach ($orgs as $o): ?>
					<li><?php if ($o[1]): ?><img src="<?= h($o[1]) ?>" alt="<?= h($o[0]) ?>" loading="lazy" /><?php else: ?><?= h($o[0]) ?><?php endif; ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<p class="source">Source: <a href="https://languagetechnology.org/impact/">SIL Language Technology impact dashboard</a> and <a href="https://languagetechnology.org/survey-results/">2026 Impact Survey</a> (765 responses). App installs are Android apps on Google Play; figures as of <?= h($impact_asof) ?>.</p>
		</div>
	</section>
	<?php endif; ?>

	<section class="partner" id="partner">
		<div class="wrap">
			<div class="partner-head">
				<div class="prose">
					<h2>Thank you for <em>sending us</em></h2>
					<p class="lead">Our ministry is funded by individuals and families who give and pray, and we couldn&rsquo;t do this work without you.</p>
				</div>
				<figure class="side-photo natural">
					<div class="frame"><img src="images/photos/church-sharing.jpg" alt="Our family in Thai clothing on stage at church, Chris speaking, with our family photo on the screen beside us" loading="lazy" /></div>
					<figcaption>Sharing about our ministry at church</figcaption>
				</figure>
			</div>
			<div class="give-row">
				<div class="give" id="give">
					<div>
						<h3>Give</h3>
						<p>Gifts are tax-deductible and go to our ministry through Wycliffe Bible Translators.</p>
						<div class="give-action">
							<a class="btn" href="<?= h($give_url) ?>">Give securely online</a>
							<img class="give-logo" src="images/wycliffe-logo.svg" alt="Wycliffe Bible Translators" />
						</div>
					</div>
					<div class="check">
						Or mail a check to:
						<address>Wycliffe Bible Translators<br />P.O. Box 628200<br />Orlando, FL 32862</address>
						Please include a note: &ldquo;Preference for the Wycliffe ministry of Chris and Rebecca Hirt, #284575.&rdquo;
					</div>
				</div>
				<aside class="budget" aria-labelledby="budget-title">
					<h3 id="budget-title">Wycliffe Ministry Budget</h3>
					<p>Wycliffe sets a monthly budget for each member, based on family size and where they serve. It covers ministry expenses, insurance and retirement, Social Security and taxes, and Wycliffe&rsquo;s administrative costs. What&rsquo;s left is our take-home pay.</p>
					<p>Your gifts are what keep us in this work.</p>
				</aside>
			</div>
		</div>
	</section>

	<section class="join" id="join">
		<div class="wrap">
			<figure class="side-photo">
					<div class="frame"><img src="images/photos/rice-fields.jpg" alt="Planting rice by hand in Thailand" loading="lazy" /></div>
					<figcaption>Planting rice by hand. The harvest is plentiful.</figcaption>
				</figure>
			<div class="box">
				<div>
					<h2>Come <em>work with us</em></h2>
					<p>There&rsquo;s no shortage of good work to do in the ministry of Bible translation, from software development and IT to counseling, leadership and more. If you&rsquo;ve ever wondered whether God might be calling you to this, we&rsquo;d love to talk.</p>
				</div>
				<a class="btn" href="#signup">Talk with us</a>
			</div>
		</div>
	</section>

	<?php if ($thailand): ?>
	<section class="thailand" id="thailand">
		<div class="wrap">
			<div class="prose">
				<h2>Fourteen years <em>in Thailand</em></h2>
				<p class="lead">We&rsquo;re so thankful for the 14 years we had in Thailand, joining God in the incredible work He&rsquo;s doing in Southeast Asia.</p>
				<p>Thailand is home to our family, and we&rsquo;ll miss it. But we clearly see God&rsquo;s hand, and His grace, in bringing us back for a new chapter in Michigan.</p>
			</div>
			<div class="gallery">
				<div class="slides photos" tabindex="0" aria-label="Photos from our years in Thailand">
					<?php foreach ($thailand as $i => $photo): ?>
					<figure>
						<img src="<?= h($photo[0]) ?>" alt="<?= h($photo[1] !== '' ? $photo[1] : 'Our family in Thailand') ?>" loading="lazy" />
						<?php if ($photo[1] !== ''): ?><figcaption><?= h($photo[1]) ?></figcaption><?php endif; ?>
					</figure>
					<?php endforeach; ?>
				</div>
				<?php if (count($thailand) > 1): ?>
				<div class="gallery-nav" hidden>
					<span class="gallery-count" aria-live="polite"><span class="gallery-at">1</span> of <?= count($thailand) ?></span>
					<div class="gallery-buttons">
						<button type="button" class="gallery-prev" aria-label="Previous photo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg></button>
						<button type="button" class="gallery-next" aria-label="Next photo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg></button>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="verse-band" aria-label="Revelation 7:9">
		<div class="wrap">
			<blockquote>&ldquo;After this I looked, and behold, a great multitude that no one could number, from every nation, from all tribes and peoples and <em>languages</em>, standing before the throne and before the Lamb&hellip;&rdquo;</blockquote>
			<cite>Revelation 7:9 (ESV)</cite>
		</div>
	</section>

	<?php if ($posts): ?>
	<section class="story" id="story">
		<div class="wrap">
			<div class="section-head">
				<div>
					<h2>God is <em>writing this story</em></h2>
					<p class="muted">After walking through cancer twice, Chris is cancer-free, and we&rsquo;re grateful every day.</p>
				</div>
				<a class="btn ghost" href="https://hirtfamily.net/chris/">Read the blog</a>
			</div>
			<div class="grid4">
				<?php foreach ($posts as $post): ?>
				<a class="post" href="<?= h($post['link']) ?>">
					<?php if ($post['image'] !== ''): ?>
					<div class="thumb"><img src="<?= h($post['image']) ?>" alt="" loading="lazy" /></div>
					<?php else: ?>
					<div class="thumb empty" aria-hidden="true"></div>
					<?php endif; ?>
					<h3><?= h($post['title']) ?></h3>
					<time><?= h($post['date']) ?></time>
				</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="pray" id="pray">
		<div class="wrap">
			<h2>Pray <em>with us</em></h2>
			<ul class="prayer">
				<li>That God would raise up new leaders for our team and our organization.</li>
				<li>For wisdom as Chris leads a large, global department.</li>
				<li>For Rebecca as she cares for missionaries and the leaders who serve them.</li>
				<li>For our kids to grow in wisdom and knowledge of the Lord, and to serve Him where they are.</li>
				<li>For our continued adjustment to life in the US.</li>
			</ul>
		</div>
	</section>

	<section class="newsletters" id="newsletters">
		<div class="wrap">
			<div class="section-head">
				<div>
					<h2>Hirt Family <em>News</em></h2>
					<p class="muted">Our newsletter: updates on the work, prayer requests and family news, a few times a year.</p>
				</div>
				<div class="actions">
					<a class="btn" href="/sil/newsletters/latest/">Read the latest</a>
					<a class="btn ghost" href="#signup">Sign up</a>
				</div>
			</div>
			<?php if ($newsletters): ?>
			<div class="grid4">
				<?php foreach ($newsletters as $n): ?>
				<a class="issue" href="/sil/newsletters/<?= h($n['month']) ?>/">
					<div class="cover"><img src="/sil/newsletters/<?= h($n['month']) ?>/thumb.jpg" alt="<?= h($n['label']) ?> newsletter cover" loading="lazy" /></div>
					<span><?= h($n['label']) ?></span>
				</a>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="signup" id="signup">
		<div class="wrap">
			<div>
			<h2>Say hi <em>or sign up</em></h2>
			<p class="muted">Get our newsletter by email. Add your postal address if you&rsquo;d like a printed copy, or just send us a note.</p>
			<form id="signup-form" action="https://formspree.io/f/<?= h($FORMSPREE_ID) ?>" method="POST">
				<input type="hidden" name="_subject" value="Partner page: newsletter sign-up / message" />
				<div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="_gotcha" tabindex="-1" autocomplete="off" /></label></div>
				<div class="row">
					<div><label for="f-name">Name</label><input id="f-name" type="text" name="name" autocomplete="name" required /></div>
					<div><label for="f-email">Email</label><input id="f-email" type="email" name="email" autocomplete="email" required /></div>
				</div>
				<label for="f-msg">Postal address and/or a personal message (optional)</label>
				<textarea id="f-msg" name="message"></textarea>
				<button class="btn" type="submit">Send</button>
				<div class="form-msg" role="status" hidden></div>
			</form>
			</div>
			<figure class="side-photo">
					<div class="frame"><img src="images/photos/family-bike-ride.jpg" alt="Our family on a bike ride in Thailand" loading="lazy" /></div>
					<figcaption>You can&rsquo;t buy happiness, but you can ride bikes as a family. And that&rsquo;s pretty close.</figcaption>
				</figure>
		</div>
	</section>

</main>

<footer class="site">
	<div class="wrap">
		<span>&copy; <?= date('Y') ?> Chris and Rebecca Hirt &middot; Serving with Wycliffe Bible Translators and SIL Global</span>
	</div>
</footer>

<script>
(function () {
	var form = document.getElementById('signup-form');
	if (!form || !window.fetch) return;
	var msg = form.querySelector('.form-msg');
	var btn = form.querySelector('button[type=submit]');
	function show(cls, text) { msg.className = 'form-msg ' + cls; msg.textContent = text; msg.hidden = false; }
	form.addEventListener('submit', function (e) {
		e.preventDefault();
		btn.disabled = true; btn.textContent = 'Sending…'; msg.hidden = true;
		fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
			.then(function (res) {
				if (!res.ok) throw new Error(res.status);
				form.querySelectorAll('.row, label[for=f-msg], textarea, button').forEach(function (el) { el.hidden = true; el.style.display = 'none'; });
				show('ok', 'Thank you! We got your message and will be in touch.');
			})
			.catch(function () {
				btn.disabled = false; btn.textContent = 'Send';
				show('err', 'Sorry, that didn’t go through. Please try again, or email us at chrisandbecca@hirtfamily.net.');
			});
	});
})();
</script>

<?php if ($impact): ?>
<script>
(function () {
	var D = <?= json_encode($impact_js) ?>;
	var chart = document.getElementById('impact-chart');
	var out = document.getElementById('impact-value');
	var label = document.getElementById('impact-label');
	if (!chart || !out) return;
	var plot = chart.querySelector('.plot'), dot = chart.querySelector('.dot'), rule = chart.querySelector('.rule');
	var pts = D.points, span = D.t1 - D.t0, last = pts[pts.length - 1];
	var finalLabel = label.textContent;
	var ymax = <?= json_encode($ymax) ?>;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
	var fmt = new Intl.NumberFormat('en-US');

	function valueAt(t) {
		for (var i = 1; i < pts.length; i++) {
			if (t <= pts[i][0]) {
				var a = pts[i - 1], b = pts[i], k = (t - a[0]) / (b[0] - a[0]);
				return a[1] + (b[1] - a[1]) * k;
			}
		}
		return last[1];
	}
	function show(f, scrub) {
		f = Math.max(0, Math.min(1, f));
		var t = D.t0 + f * span, v = valueAt(t);
		dot.style.left = rule.style.left = (f * 100) + '%';
		dot.style.top = (100 * (1 - v / ymax)) + '%';
		out.textContent = fmt.format(Math.round(v));
		if (scrub) {
			var d = new Date(t);
			label.textContent = 'Scripture app installs by ' + months[d.getUTCMonth()] + ' ' + d.getUTCFullYear();
		}
	}
	function reset() { chart.classList.remove('scrubbing'); show(1); out.textContent = fmt.format(last[1]); label.textContent = finalLabel; }

	// Scrub with mouse, touch or arrow keys.
	var kf = 1;
	function fromEvent(e) { var r = chart.getBoundingClientRect(); return (e.clientX - r.left) / r.width; }
	chart.addEventListener('pointermove', function (e) { if (playing) return; chart.classList.add('scrubbing'); show(fromEvent(e), true); });
	chart.addEventListener('pointerdown', function (e) { if (playing) return; chart.classList.add('scrubbing'); show(fromEvent(e), true); });
	chart.addEventListener('pointerleave', reset);
	chart.addEventListener('keydown', function (e) {
		if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight' && e.key !== 'Home' && e.key !== 'End') return;
		e.preventDefault();
		kf = e.key === 'Home' ? 0 : e.key === 'End' ? 1 : Math.max(0, Math.min(1, kf + (e.key === 'ArrowRight' ? 1 : -1) / 16));
		chart.classList.add('scrubbing'); show(kf, true);
	});
	chart.addEventListener('blur', function () { kf = 1; reset(); });

	// The one moment: draw the line and count up the first time the chart scrolls into view.
	var playing = false;
	if (!reduce && 'IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			if (!entries[0].isIntersecting) return;
			io.disconnect();
			playing = true;
			var start = performance.now(), dur = 2600;
			(function frame(now) {
				var p = Math.min(1, (now - start) / dur), e = 1 - Math.pow(1 - p, 3);
				plot.style.clipPath = 'inset(-10% ' + ((1 - e) * 100) + '% -10% 0)';
				show(e);
				if (p < 1) requestAnimationFrame(frame);
				else { plot.style.clipPath = ''; playing = false; reset(); }
			})(start);
		}, { threshold: 0.5 });
		io.observe(chart);
	}

})();
</script>
<?php endif; ?>

<script>
(function () {
	// Thailand photo slider: swipe or scroll; the arrows step one slide at a time.
	document.querySelectorAll('.gallery').forEach(function (g) {
		var track = g.querySelector('.slides'), nav = g.querySelector('.gallery-nav');
		if (!track || !nav) return;
		var slides = track.children, at = g.querySelector('.gallery-at');
		var prev = g.querySelector('.gallery-prev'), next = g.querySelector('.gallery-next');
		nav.hidden = false;
		var cur = 0;
		function show(i) {
			cur = i;
			at.textContent = i + 1;
			prev.disabled = i === 0;
			next.disabled = i === slides.length - 1;
		}
		function go(i) {
			i = Math.max(0, Math.min(slides.length - 1, i));
			show(i);
			track.scrollTo({ left: i * track.clientWidth });
		}
		prev.addEventListener('click', function () { go(cur - 1); });
		next.addEventListener('click', function () { go(cur + 1); });
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') { e.preventDefault(); go(cur - 1); }
			if (e.key === 'ArrowRight') { e.preventDefault(); go(cur + 1); }
		});
		// After a swipe settles, sync the counter to the slide in view.
		var t;
		track.addEventListener('scroll', function () {
			clearTimeout(t);
			t = setTimeout(function () { show(Math.round(track.scrollLeft / track.clientWidth)); }, 120);
		});
		show(0);
	});

	// Quote boxes (Why it matters, the survey quotes): fade to the next quote every
	// 5 seconds while the box is on screen, with a dot per quote. Pauses while the
	// pointer or keyboard focus is on the box.
	document.querySelectorAll('.voices').forEach(function (voices) {
		var figs = voices.querySelectorAll('figure');
		var dotsEl = voices.nextElementSibling;
		if (figs.length < 2 || !dotsEl || !dotsEl.classList.contains('dots')) return;
		var cur = 0, held = false, visible = false, timer;
		voices.classList.add('rotating');
		dotsEl.hidden = false;
		figs.forEach(function (f, i) {
			var b = document.createElement('button');
			b.type = 'button';
			b.setAttribute('aria-label', 'Show quote ' + (i + 1) + ' of ' + figs.length);
			b.addEventListener('click', function () { go(i); schedule(); });
			dotsEl.appendChild(b);
		});
		var btns = dotsEl.querySelectorAll('button');
		function go(i) {
			figs[cur].classList.remove('on'); btns[cur].removeAttribute('aria-current');
			cur = (i + figs.length) % figs.length;
			figs[cur].classList.add('on'); btns[cur].setAttribute('aria-current', 'true');
		}
		function schedule() {
			clearTimeout(timer);
			if (held || !visible || document.hidden) return;
			timer = setTimeout(function () { go(cur + 1); schedule(); }, 5000);
		}
		go(0);
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (es) { visible = es[0].isIntersecting; schedule(); }, { threshold: .5 }).observe(voices);
		} else { visible = true; schedule(); }
		document.addEventListener('visibilitychange', schedule);
		[voices, dotsEl].forEach(function (el) {
			el.addEventListener('mouseenter', function () { held = true; schedule(); });
			el.addEventListener('mouseleave', function () { held = false; schedule(); });
			el.addEventListener('focusin', function () { held = true; schedule(); });
			el.addEventListener('focusout', function () { held = false; schedule(); });
		});
	});
})();
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-R4JHL5D745"></script>
<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());
	gtag('config', 'G-R4JHL5D745');
</script>

</body>
</html>
