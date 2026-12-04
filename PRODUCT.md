# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
Two audiences, about equally:
- **Current supporters:** friends, family and churches who already give or pray. They come back for updates on the work and the family.
- **New people:** people who heard the Hirts speak or were sent a link, and are deciding whether to partner.

Both are mostly non-technical. Many will read on a phone after following a link from a newsletter or email.

## Product Purpose
This is the partner page (hirtfamily.net/partner/) for Chris and Rebecca Hirt, missionaries with Wycliffe Bible Translators and SIL Global. It tells their current story and invites people to support it.

Success means:
- **New monthly partners:** people give through the Wycliffe giving link.
- **Newsletter sign-ups:** people join through the Formspree form.

Secondary aims: prayer, and recruiting conversations about joining the team.

## Positioning
A personal, first-person invitation from one family, not an organizational appeal:
- **Chris:** Director of Language Technology, leading a global team of 80+ people on six continents who build software for Bible translation and language development.
- **Rebecca:** a licensed professional counselor who cares for missionaries and consults with their administrators.
- **Where:** they work remotely from Grand Rapids, Michigan.
- **History:** they served in Thailand from 2010 to 2026.

## Operating Context
- A single PHP page on shared hosting, uploaded by hand.
- Two parts of the page update themselves and must keep working:
  - **Blog posts:** the latest 4 from the WordPress RSS feed at hirtfamily.net/chris/feed/.
  - **Newsletters:** the latest 4 issues from `../sil/newsletters/YYYY-MM/` folders, each with a `thumb.jpg`. The newsletter is the "Hirt Family News", sent a few times a year.
- Giving happens off-site on wycliffe.org. Checks go by mail to Wycliffe.

## Capabilities and Constraints
- **Giving link:** https://www.wycliffe.org/partner/hirt5.
- **Check address:** Wycliffe Bible Translators, P.O. Box 628200, Orlando, FL 32862. Checks need a note: "preference for the Wycliffe ministry of Chris and Rebecca Hirt #284575".
- **Sign-up form:** Formspree form `xgaywbwb`, submitted with AJAX.
- **Contact:** chrisandbecca@hirtfamily.net.
- **Page settings:** the page is `noindex` and carries Google Analytics tag G-R4JHL5D745.
- **Server:** must run on the host's PHP without newer-than-7.4 syntax.

## Brand Commitments
- Include both the **Wycliffe Bible Translators logo** and the **SIL Global logo**. The logo files are not in the project yet and must be supplied, not recreated.
- **Voice:** warm, grateful, faith-forward, first person ("we"). Lead with opportunity and God's work, not hardship.
- **Health:** Chris is cancer-free (since Easter 2025). This may be mentioned in passing; the blog carries that story.
- **Don't mention** WhatsApp, the prayer calendar, or Thailand as their current home.

## Evidence on Hand
- **Family photo:** `partner/images/hero.jpg`. Higher-resolution versions are coming.
- **Chris at work:** `partner/images/chris-desk.jpg`.
- **Rebecca:** `partner/images/rebecca.jpg`.
- **Quotes from the November 2026 newsletter:**
  - The Bloom quote: "largest library of minority language materials in human history".
  - A note thanking the team for fonts for languages in India.
- **Prayer requests from the November 2026 newsletter:** new leaders for the team, the kids' growth, adjusting to life in the US.
- **Don't fabricate:** there are no testimonials from donors, funding goals or progress figures. Don't invent any.

## Product Principles
1. **Gratitude first.** Every section sounds like thanks and invitation, never pressure.
2. **Make the two asks unmissable:** give monthly, and sign up for the newsletter. Prayer and recruiting support them; they don't compete.
3. **Serve both returning supporters and newcomers.** Fresh updates (blog, newsletters) for the first group, a clear story of what they do for the second.
4. **Truthful and current:** only real facts, quotes and photos, kept up to date.
