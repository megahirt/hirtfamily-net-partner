# Partner page redesign — design

## Why
The page at hirtfamily.net/partner/ still describes a family living in Thailand doing field work. The Hirts now work remotely from Grand Rapids, MI. Chris is Director of Language Technology (80+ people, 6 continents), Chris has been cancer-free since Easter 2025, and Rebecca counsels missionaries and consults with administrators. The page needs new words and new things to feature. The tone is gratitude and opportunity, not struggle.

## Goals
- Tell the current story: what each of us does, where we're based, and why it matters now (languages still waiting, technology opening new doors).
- Two clear asks: **partner with us** (give and pray), and **join the team** (talk with us about this line of work).
- Keep the live content working: latest blog posts from the WordPress RSS feed, and the latest 4 newsletters from `../sil/newsletters/YYYY-MM/`.
- Look good and load fast on phones.

## Non-goals and anti-goals
- No prayer calendar, Thailand gallery, or old ministry video.
- Don't lead with illness. The blog keeps that story; the page links to it.
- Don't depend on photos of remote work, since there are few.
- WhatsApp is not mentioned.

## Approach (chosen: option 1)
1. **Fresh hand-built `index.php` (chosen).** Single file with modern CSS and no jQuery or template assets. The two PHP feeds carry over.
2. Restyle the content in the current HTML5 UP "Overflow" template. Rejected: it would still look like the old site.
3. Switch to a different HTML5 UP template. Rejected: same jQuery/Sass baggage, and it's shaped by a template instead of the story.

## Page outline
1. **Hero:** family photo, "The Hirt Family", "Enabling Bible translation around the world", "Grand Rapids, MI · Wycliffe Bible Translators / SIL Global". Buttons: Partner with us, Our story.
2. **What we do:** two cards.
   - Chris: Director of Language Technology. Leads 80+ people on 6 continents building tools such as Bloom, Paratext, Scripture App Builder and fonts. Uses the "Director's Desk" photo.
   - Rebecca: counselor to missionaries and consultant to administrators.
3. **Why it matters:** the languages still waiting, plus a short line on how technology opens new doors (mobile, audio Bibles, literacy, print). Includes the Bloom quote and the India fonts quote from the November 2026 newsletter.
4. **Partner with us:**
   - Give: the Wycliffe online link (primary) and check details (#284575).
   - Pray: the current requests from the newsletter.
5. **Join the team:** "There's no shortage of good work in Bible translation." Asks people to talk with us.
6. **Our story:** latest 4 blog posts, pulled automatically, plus a "Read the blog" link.
7. **Newsletters:** latest 4, pulled automatically, plus "Read the latest" and a sign-up form.
8. **Footer:** copyright line. Keeps the Google Analytics tag and `noindex`.

## Claude's calls (correct any of these)
- **Fonts and look:** a serif display font with a clean sans for body text, warm neutral colors with one deep green accent (echoing the newsletter), and light and dark modes.
- **Photos:** Chris will drop in higher-quality versions, so the layout is designed for large photos. The page uses three fixed names: `images/hero.jpg` (family), `images/chris-desk.jpg`, and `images/rebecca.jpg`. Until the real files arrive, placeholders are made from `2025family.jpg` and crops of the November 2026 newsletter.
- **"Help with Expenses" button:** dropped from the page. That page is a medical/transition appeal and the tone is now forward-looking. The blog still links to it.
- **"Join the team":** a mailto to chrisandbecca@hirtfamily.net.
- **Sign-up form (updated to current Formspree):**
  - Posts to `https://formspree.io/f/FORM_ID`. The ID sits in one PHP variable at the top of the file. Chris creates the form in the Formspree dashboard and pastes its ID in.
  - Submits with `fetch` (`Accept: application/json`) so the visitor stays on the page and sees a thank-you or an error message inline.
  - Without JavaScript, it falls back to a normal POST and Formspree's own thank-you page. A custom `_next` redirect needs a paid plan, so it isn't used.
  - Fields: name, `email` (type=email, required), and message (postal address and/or note).
  - Also sends `_subject`, plus a hidden `_gotcha` honeypot field to catch spam.
- **PHP output:** feed titles and URLs get `htmlspecialchars`. The feed fetch gets a timeout and fails quietly (the section hides) instead of breaking the page. Thumbnails that aren't JPG are also found.
- **Old assets:** the new page doesn't use `assets/` or the old images. They stay on disk; delete them on the server whenever you like.

## Left to the builder
Exact copy wording within the points above, spacing, breakpoints, and icon choice.

## Testing
Run locally with `php -S`, using a stub `../sil/newsletters` folder. Check at phone and desktop widths, in light and dark mode, and with the RSS feed unreachable.
