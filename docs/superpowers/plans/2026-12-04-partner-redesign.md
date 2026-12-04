# Partner Page Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace `partner/index.php` with a fresh, hand-built page that tells the Hirts' current story. The two live feeds (blog RSS, newsletter folders) and an updated Formspree sign-up must keep working.

**Architecture:**
- One `index.php`: PHP at the top builds the data, then HTML with inline CSS and a small inline script for the form.
- Feed logic lives in `lib/feeds.php` so a CLI test script can call it without rendering the page.
- No jQuery, no `assets/`.

**Tech Stack:**
- PHP 8 with curl and SimpleXML (the same ones the old page used).
- Plain CSS with custom properties and dark mode.
- Google Fonts: Fraunces for headings, Inter for body.
- Vanilla JS `fetch` for Formspree.

**Spec:** `docs/2026-12-04-partner-redesign-design.md`

## Global Constraints
- **Server compatibility:** runs on the existing host's PHP. Use no syntax newer than PHP 7.4, so no `match` and no named args. Arrow functions are OK.
- **Head tags:** keep `<meta name="robots" content="noindex">` and the Google tag `G-R4JHL5D745`.
- **Paths that must not change:**
  - Newsletters are read from `../sil/newsletters/YYYY-MM/` and linked as `/sil/newsletters/$month/` with `thumb.jpg`.
  - The "Read the latest" link goes to `/sil/newsletters/latest/`.
  - The blog feed is `https://hirtfamily.net/chris/feed/`, and the blog home is `https://hirtfamily.net/chris/`.
- **Giving details, copied exactly:**
  - Link: `https://www.wycliffe.org/partner/hirt5`
  - Check address: Wycliffe Bible Translators, P.O. Box 628200, Orlando, FL 32862
  - Note to include: "preference for the Wycliffe ministry of Chris and Rebecca Hirt #284575"
- **Formspree:**
  - Form action: `https://formspree.io/f/<?= $FORMSPREE_ID ?>`, with `$FORMSPREE_ID = 'YOUR_FORM_ID'` set at the top of the file.
  - Fields: `name`, `email` (type=email, required), `message`, `_subject`, and `_gotcha`.
- **Join the team:** `mailto:chrisandbecca@hirtfamily.net`.
- **Words to avoid:** no mention of WhatsApp, Thailand-as-current, the prayer calendar, or "Lymphoma" in headings.
- **Photo filenames:** `images/hero.jpg`, `images/chris-desk.jpg`, `images/rebecca.jpg`.

## Review Focus
1. **RSS feed unreachable or slow.** The page still renders quickly (curl timeout of 5s) and the "Our story" section is hidden. *Test in Task 1.*
2. **Post title with `&`, quotes or `<`.** It is escaped in the HTML, so the markup doesn't break. *Test in Task 1.*
3. **Post with a PNG/WebP thumbnail, or no image.** The thumbnail is still found, or a tidy placeholder tile is shown, never a broken `<img>`. *Test in Task 1.*
4. **Newsletter folder missing, or not in YYYY-MM form.** Odd folder names are skipped. A missing folder gives an empty list and the section shows only its buttons. *Test in Task 1.*
5. **Form submitted with JS on but Formspree errors (e.g. ID not set yet).** The visitor sees an inline error with the email address, not a silent failure. *Checked in Task 3.*

---

### Task 0: Local PHP
- [ ] `brew install php`, then `php -v` shows 8.x and `php -m` lists `curl` and `SimpleXML`.

### Task 1: Feed functions

**Files:**
- Create: `partner/lib/feeds.php`
- Test: `tests/feeds_test.php`, and fixtures in `tests/fixtures/feed.xml` and `tests/fixtures/sil/newsletters/{2026-11,2025-11,2025-02,2024-08,2024-05,notes}/`

**Interfaces (produces):**
- `fetch_blog_posts(string $url, int $limit = 4): array`
  - Returns a list of `['title'=>string,'link'=>string,'date'=>string 'F j, Y','image'=>string|'' ]`.
  - Returns `[]` on any failure.
  - curl timeout is 5s.
- `parse_blog_feed(string $xml, int $limit): array`
  - The pure parser that `fetch_blog_posts` calls.
  - Image: first `https://…\.(jpe?g|png|webp)` in the description, preferring a `-300x` variant.
- `list_newsletters(string $dir, int $limit = 4): array`
  - Returns a list of `['month'=>'2026-11','label'=>'November 2026']`, newest first.
  - Only `^\d{4}-\d{2}$` folders count.
  - Returns `[]` if the folder is missing.
- `h(string $s): string`: `htmlspecialchars` with `ENT_QUOTES`, UTF-8.

- [ ] **Write `tests/feeds_test.php`** as a tiny assert script that exits 1 on failure. Its checks:
  - **Valid feed:** `parse_blog_feed(fixture, 4)` returns 4 items. The first title is `Ben & Jerry's <test>` (raw). Its image ends in `-300x169.jpg`. One item has a `.png` image. One has `image === ''`.
  - **Bad input:** `parse_blog_feed('not xml', 4) === []`.
  - **Unreachable feed:** `fetch_blog_posts('http://127.0.0.1:9/feed', 4) === []` and finishes in under 6s.
  - **Newsletter folders:** `list_newsletters('tests/fixtures/sil/newsletters')` gives months `['2026-11','2025-11','2025-02','2024-08']`, and the first label is `November 2026`.
  - **Missing folder:** `list_newsletters('/nope') === []`.
  - **Escaping:** `h('a"<b')` gives `a&quot;&lt;b`.
- [ ] Run `php tests/feeds_test.php`. It should fail, because the functions are undefined.
- [ ] Implement `partner/lib/feeds.php`.
- [ ] Run `php tests/feeds_test.php` again. It should print `ok` and exit 0.

### Task 2: Page markup, styles and images

**Files:**
- Replace: `partner/index.php`. Keep the old one as `partner/index.old.php` for reference; don't upload it.
- Create: `partner/images/hero.jpg`, `partner/images/chris-desk.jpg`, `partner/images/rebecca.jpg` as placeholders.
  - `hero.jpg`: copy of `2025family.jpg`.
  - `chris-desk.jpg`: crop from the newsletter `part2.jpg`.
  - `rebecca.jpg`: crop of Rebecca from the newsletter family photo.
  - Use `sips` to make them.

**Interfaces (consumes):** Task 1 functions via `require __DIR__.'/lib/feeds.php'`.

- [ ] **Build sections in the spec's order,** with ids `#top`, `#what`, `#why`, `#partner`, `#join`, `#story`, `#newsletters`, `#signup`:
  - **Header:** sticky and minimal, with "The Hirt Family" and anchor links (Partner, Our story, Newsletters, Give button).
  - **"Our story":** rendered only if posts are non-empty.
  - **Images:** every `<img>` has meaningful alt text and `loading="lazy"`, except the hero.
- [ ] **Copy:** write it from the spec. These points must appear:
  - 80+ people, 6 continents.
  - Bloom, Paratext, Scripture App Builder, fonts.
  - Audio Bibles and mobile.
  - "cancer-free" at most once, in passing, in the story section intro.
  - The Bloom quote and the India fonts quote.
  - Pray requests taken from the November 2026 newsletter (new leaders; the kids growing in wisdom; continued adjustment to US life).
  - Join: "There's no shortage of good work to do in the ministry of Bible translation."
- [ ] **Run it:** `php -S localhost:8080 -t <root>`, with `<root>` holding `partner/` and a copy of the fixture `sil/`. `curl -s localhost:8080/partner/ | grep -c 'class="post"'` should print 4 (live feed). The page should contain no `WhatsApp`, `Lymphoma` or `prayer_calendar`.

### Task 3: Formspree sign-up

**Files:** Modify `partner/index.php` (the `#signup` section and the inline script).

- [ ] **Form markup:**
  - `<form action="https://formspree.io/f/<?= h($FORMSPREE_ID) ?>" method="POST">` containing the fields from Global Constraints.
  - `_gotcha` is visually hidden.
  - `_subject` = "Partner page: newsletter sign-up / message".
- [ ] **Script:** on submit, call `preventDefault` and `fetch(form.action, {method:'POST', body:new FormData(form), headers:{Accept:'application/json'}})`.
  - If `res.ok`: replace the form with a thank-you message.
  - Otherwise, or on a network error: show an inline error naming chrisandbecca@hirtfamily.net.
  - Disable the button while sending.
- [ ] **Verify in the browser pane:** with `YOUR_FORM_ID` still in place, submitting shows the inline error. No real submission is sent anywhere else.

### Task 4: Visual check
- [ ] **Look at it in the browser pane:**
  - Desktop width and 375px width, with no horizontal scroll.
  - Light and dark color schemes.
  - With the feed URL temporarily pointed at `http://127.0.0.1:9/`, the story section is hidden and the rest of the page is intact.
- [ ] **Hand-off list for Chris:**
  - Which files to upload: `partner/index.php`, `partner/lib/`, and `partner/images/{hero,chris-desk,becca}.jpg`.
  - Where to paste the Formspree ID.
  - Which photos to replace.
