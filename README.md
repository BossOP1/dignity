# Dignity Brain Health — Website Redesign (Homepage First)

Build brief for the new **dignitybrainhealth.com**, prepared by MyKohi.
Sources: the client's *Website Discovery Questionnaire* (Dec 3, 2026, in `assets/onboarding-form/`) and a content audit of the live site (fetched Dec 16, 2026).

---

## 1. Project at a glance

| | |
|---|---|
| Practice | Dignity Brain Health (founded 2017) |
| Primary contact | Omar Haque, MD — Founder & Medical Director |
| Email / phone | info@dignitybrainhealth.com · (617) 855-7288 |
| Address | 1101 Beacon Street, Suite 8W, Brookline, MA 02446 |
| Hours | Mon–Fri 9:00 AM – 6:00 PM · Sat/Sun closed |
| Live site | https://dignitybrainhealth.com (WordPress) |
| Social | instagram.com/dignitybrainhealth · facebook.com/dignitybrainhealth |
| Competitors | Cambridge Biotherapies · Stella Mental Health · Boston Medical Center |
| Inspiration | everhealth.net (minimal, instant trust — **not** its green) · mindpath.com (clear services + trust signals) · **cambridgepsych.org** (clean, easy on the eyes; services clear at a glance; social trust up front incl. a "featured in" strip; clear CTA) |

**What success means to the client:** excellent organic SEO and more form submissions.

### Top goals
1. Improve organic rankings (SEO).
2. Increase conversions for **TMS** and **medication management**.
3. One primary action: **submit the HubSpot onboarding form**.

### Three words visitors should leave with
**Trust. Hope. Confidence.**

### Emotional journey
Uncertainty → trust · Discouragement → hope · Hesitation → action.

Every visitor should come away believing:
1. These people are highly qualified.
2. They understand what I'm going through.
3. They may be able to help me even if other treatments have failed.
4. I can afford care here (insurance).
5. Getting started is easy.

---

## 2. Services (priority order)

| # | Service | Delivery | Where |
|---|---|---|---|
| 1 | **TMS Therapy for Depression** — main marketing and visual focus | In person | Brookline / Greater Boston, MA |
| 2 | Psychiatric Medication Management | Telehealth (in person when clinically appropriate) | MA, FL, NH, NJ |
| 3 | Therapy & Counseling | Telehealth | MA, TX, FL |

> ⚠️ **Confirm with client:** the live site lists different telehealth states on different pages. For example, the therapy page says MA/FL/NJ/NH and the insurance FAQ says MA/FL/NJ/NH/TX. Until the client confirms, the questionnaire's lists (above) are the source of truth.

**Conditions treated:** Depression · Treatment-Resistant Depression · Anxiety · PTSD · OCD · ADHD · Insomnia & Sleep · Panic Disorder · Social Anxiety · PMDD · Life stress & adjustment (therapy).

---

## 3. Brand & design direction

**Feel:** modern, sophisticated, warm, trustworthy, hopeful. It should combine the credibility of an academic medical center with the warmth of a boutique practice.

### Client direction (Dec 16, 2026)
- **CTA text uses Title Case**: main words capitalized, short words (a, an, the, and, for, to, of, in, on) lowercase unless first ("Get Started", "Check If TMS Is Right for Me", "Check My Coverage"). Applies to buttons and arrow links, not to running text.
- **Sticky top banner** that follows the visitor while scrolling: announcement bar (Accepting New Patients | In-Person & Online Care | Most Major Insurance Plans Accepted; no phone, per kick-off: steer patients to the intake forms) + navigation with an always-visible **Get started** button.
- **More vibrant CTAs** than cambridgepsych.org: electric-violet gradient (`#6F00FF → #9A40FF`) with a glow shadow.
- **Media mentions / logos strip on the homepage** for social trust, directly under the hero.
- **Transparent navbar over the hero** (homepage): white logo and links on the photo, turning solid white on scroll or when the mobile menu opens. Enable it per page with `'transparent_header' => true` in `$page`; other pages keep the solid sticky header.
- From cambridgepsych.org: short hero + one clear CTA, trust pillars right below, three service cards, team strip, "Members of / Featured in" strips, 3-step "How to get started".

### Colors (official, from `assets/Dignity-BrandGuide.pdf`)

| Tailwind token | Hex | Use |
|---|---|---|
| `brand-950` | `#1A0066` (derived) | Footer, dark "How TMS works" section |
| `brand-900` | `#260099` | Top banner, deep headings |
| `brand-800` | `#4400D9` | Links, CTA hover |
| `brand-700` | `#5A00EC` (derived) | Icon accents, button hover |
| `brand-600` | `#6F00FF` | **Primary CTA** (vibrant violet) |
| `brand-500` | `#9A40FF` | CTA gradient end, accents |
| `brand-300` | `#CE88FF` | Decorative accents |
| `brand-200` | `#DEA6FF` (derived) | Quote marks, slider dots |
| `brand-100` | `#EDC5FF` | Borders, soft fills |
| `brand-50` | `#F7F0FF` (derived) | Section tints |
| `mist` | `#E2E4EF` | Dividers, card rings |
| `ink` | `#1D1733` | Body text |

### Typography
- **Montserrat** only (brand guide), self-hosted as a variable font (`assets/fonts/`), `font-display: swap`, preloaded.

### Logo
- Source: `assets/logo/_Dignity-Logo-01.png` (1730 px). Optimized copies in `assets/images/` (color + white for dark backgrounds). An SVG would still be ideal.

### Do
- Clean, minimalist layout; short paragraphs; clear visual hierarchy.
- Real photos: clinicians, office, telehealth visits, TMS equipment (Magstim coil), treatment room. A small amount of high-converting stock or AI imagery is acceptable.
- Subtle animation, simple infographics (e.g. "How TMS works", "Your first 3 steps").
- Show prominently: Harvard-trained leadership, credentials, publications, insurance logos, Google reviews.

### Avoid
- Cold, sterile hospital look; generic corporate mental-health sites.
- Walls of text (the client's main complaint about the current site).
- Stock photos of visibly distressed people.
- Pop-ups, heavy animation, clutter.
- Aggressive sales language or exaggerated medical promises.
- Slow pages; complicated scheduling.

---

## 4. Tech stack (plain PHP, no frameworks)

- **PHP 8** pages + shared partials. No React or any JS framework.
- **Tailwind CSS v3**, compiled once to a static `dist/styles.css` (≈33 KB minified, ≈6 KB gzipped). Node is only needed on a developer machine to rebuild CSS. The server only needs PHP.
- ~6 KB of vanilla JS (`assets/js/main.js`): sticky-header shadow, mobile menu, service tabs, review slider (scroll-snap, arrows, dots, autoplay that pauses on hover/focus/touch and is off for reduced motion), lazy HubSpot loading, subtle fade-in.
- **HubSpot**: three forms (TMS / medication management / therapy), portal `50091552`, IDs in `includes/config.php`, embedded with HubSpot's current embed (`hs-form-frame`, `js.hsforms.net/forms/embed/<portal>.js`). The script loads only when a form block nears the viewport.
- Images: WebP, explicit `width`/`height`, lazy below the fold, `fetchpriority="high"` on the hero.

```
dignity/
├── index.php                 # Homepage
├── includes/
│   ├── config.php            # ALL site facts: NAP, services, team, insurers, FAQs, reviews, HubSpot IDs
│   ├── header.php            # <head> SEO tags + sticky banner + nav
│   └── footer.php            # Crisis line, NAP, links, scripts
├── src/input.css             # Tailwind entry + components (.btn-cta etc.)
├── dist/styles.css           # Built CSS (commit/upload this)
├── tailwind.config.js        # Brand tokens
├── assets/
│   ├── js/main.js
│   ├── fonts/                # Montserrat variable (woff2)
│   ├── images/               # Optimized WebP used by the site (+ team/, insurance/)
│   │   ├── 02_Staff Photos/  # Client originals (not used directly; keep out of production upload)
│   │   └── 03_Office Photos/ # Client originals (not used directly; keep out of production upload)
│   ├── logo/  onboarding-form/  Dignity-BrandGuide.pdf
├── build.php                 # Renders PHP → static HTML in public/ (Netlify)
├── netlify.toml              # Netlify build command, headers, redirects
├── public/                   # Build output (generated, git-ignored)
├── favicon.ico  robots.txt  sitemap.xml  .htaccess
└── README.md
```

```bash
npm install            # once
npm run dev            # watch & rebuild CSS while editing
npm run build          # minified production CSS
npm run serve          # php -S localhost:8000 → open http://localhost:8000
php build.php          # static build into public/ (needs npm run build first)
```

### Deploying to Netlify (current)

Netlify serves static files only; it cannot run PHP when a visitor loads a page. So PHP runs **once at build time**: `build.php` renders each page to HTML and copies the assets into `public/`, which Netlify publishes.

1. Push the project to a Git repo (GitHub/GitLab/Bitbucket). `node_modules/` and `public/` are ignored.
2. In Netlify: **Add new site → Import an existing project**, pick the repo. Netlify reads `netlify.toml`:
   - Build command: `npm run build && php build.php`
   - Publish directory: `public`
   - `PHP_VERSION = 8.2`, `NODE_VERSION = 20`
3. Deploy. Every push rebuilds the site.

Test the exact output locally: `npm run build && php build.php && php -S localhost:8080 -t public`.

What gets published: `index.html`, a branded `404.html`, `dist/styles.css`, `assets/js`, `assets/fonts`, `assets/images` (except the raw `02_Staff Photos/` and `03_Office Photos/` folders), `favicon.ico`, `robots.txt`, `sitemap.xml`. Source files (`includes/`, `src/`, PDFs, logo source) never reach the CDN.

**Adding a page:** create the `.php` file, then add it to `$pages` in `build.php`, e.g. `'tms-therapy.php' => 'tms-therapy/index.html'` (this keeps the existing `/tms-therapy/` URL).

**Netlify notes**
- `.htaccess` is ignored on Netlify. Headers (security + caching) and redirects live in `netlify.toml` instead. HTTPS and the www/non-www redirect are set in Netlify's domain settings.
- Until the other pages are built, links such as `/tms-therapy/` or `/reviews/` show the 404 page. Don't point the live domain at Netlify before those pages exist, or the current rankings will suffer.
- HubSpot forms work as-is (they're client-side embeds).

**Classic PHP hosting (later, optional):** upload everything except `node_modules/`, `src/`, `public/`, `package*.json`, `tailwind.config.js` and the raw client photo folders. `.htaccess` adds HTTPS/non-www redirects, gzip, caching and security headers, and blocks `/includes`.

### Quality check (Lighthouse, mobile, Dec 16, 2026, local server)
Performance **98** · Accessibility **100** · Best Practices **100** · SEO **100** · LCP 2.3 s · CLS 0 · TBT 40 ms (after the full-bleed photo hero).

## 5. Homepage structure

Kept deliberately lean (12 blocks). Client feedback (Dec 2026): the page felt cluttered, so repeated sections were cut and decoration was removed: no floating chips, offset color blocks or background patterns. Each section uses one card style.

1. **Top bar + transparent header**: announcement bar (no phone), nav incl. a **Locations** dropdown (Brookline office vs. telehealth states), **Get started**. The full nav shows from `xl` (1280px); below that the menu button is used.
2. **Hero**: Boston skyline photo, TMS-led H1, two CTAs.
3. **Trust bar**: one slim row: FDA-Cleared TMS · Most Major Insurance Plans Accepted · In-Person & Telehealth Care · Harvard-Trained Leadership.
4. **Credentials strip**: Published in (NEJM, AJP, Lancet Psychiatry) · Trained at Harvard Medical School · Member of Clinical TMS Society. Swap in media logos when the client supplies them.
5. **Services**: three photo cards, each with mode + states and one CTA (the whole card links to the service page).
6. **"You're not out of options"**: photo + short copy + TMS candidacy checklist.
7. **How TMS works** (dark): 4 steps + a "What published research shows" stats row, labeled *published research, not clinic-specific outcomes*.
8. **Leadership & team**: Dr. Omar Haque + clinician grid.
9. **Reviews**: slider of verbatim reviews (stars only on actual Google reviews).
10. **Insurance**: grayscale logo row + Medicare/MassHealth note (**TMS only**).
11. **Conditions we treat**: icon pills linking to each condition page.
12. **Visit our office**: details + office photo gallery.
13. **FAQ**: accordion (FAQPage schema); intro column sticky on desktop.
14. **Closing CTA**: compact band with one button per service.
15. **Footer**: NAP, services, telehealth states, policies, crisis line (988/911).

Removed on purpose: the separate "Three simple steps" section (it repeated How TMS works and the closing CTA) and the standalone "Backed by research" section (merged into How TMS works).

---

### Contact page (`/contact-us/`)

`contact-us/index.php`: office details plus the **HubSpot intake forms**, the same three forms the live site embeds on its intake pages (portal `50091552`, IDs in `includes/config.php`). The tabbed form block lives in `includes/hubspot-forms.php`. The homepage has no form: its CTAs link to `/contact-us/#form-tms` (or `-medication`, `-therapy`), which opens that tab. The live site's contact form is a WordPress (Elementor) form, not HubSpot; if the client wants a general "Reach Out" form in HubSpot, create it there and add it as a fourth form.

### Legal pages

`/privacy-policies/`, `/hipaa-policy/`, `/terms-of-service/` and `/acceptable-use-policy/` share one layout, `includes/legal-page.php`. Each page folder holds a two-line `index.php`. The policy wording, copied from the current site (effective July 29, 2026), lives in `includes/legal/<slug>.html`. Edit the wording there, and change the effective date in `legal-page.php`. Any new page must also be added to `$pages` in `build.php`.

## 6. SEO requirements

### On-page (homepage)
- **Title (≤60 chars):** `TMS Therapy & Psychiatry in Brookline, MA | Dignity Brain Health`
- **Meta description (≤155 chars):** covers TMS for depression, Brookline/Boston, telehealth medication management and therapy, insurance accepted, and a CTA.
- Exactly **one H1**; logical H2/H3 nesting; keywords used naturally.
- Canonical URL, Open Graph and Twitter card tags, `lang="en"`, favicon set, theme color.
- Descriptive `alt` text on every image (fix the current mismatches, e.g. a "genetic testing" image used on the therapy card).
- Internal links to every service, condition, insurance, and state page.

### Target keywords (homepage and TMS focus)
- TMS therapy Brookline · TMS therapy Boston · TMS for depression Massachusetts
- treatment-resistant depression Boston · psychiatrist Brookline MA
- online psychiatrist Massachusetts / Florida / New Jersey / New Hampshire
- psychiatric medication management telehealth · online therapy Massachusetts / Texas / Florida
- TMS covered by insurance · TMS vs ECT

### Structured data (JSON-LD)
The live site currently has **no JSON-LD**, which is a quick win. Add:
- `MedicalClinic` / `MedicalBusiness` with NAP, geo, hours, `areaServed`, `medicalSpecialty: Psychiatric`, `sameAs` (social profiles), `availableService` (TMS, med management, therapy).
- `Physician` for Dr. Omar Haque.
- `MedicalProcedure` / `MedicalTherapy` for TMS.
- `FAQPage` for the homepage FAQ.
- `WebSite` + `Organization` (logo).
- `AggregateRating` only if it reflects first-party reviews shown on the page and follows Google's policy.

### Preserve existing URLs (do not break rankings)
Keep these slugs, or 301-redirect any that change:
```
/mental-health-services/          /tms-therapy-brookline-ma/
/psychiatric-medication-management/  /online-therapy/
/online-psychiatrist/ (+ -massachusetts, -florida, -new-jersey, -new-hampshire)
/online-therapist-texas/
/mental-health-conditions/  /depression-treatment/  /treatment-for-treatment-resistant-depression/
/anxiety-treatment/  /ptsd-treatment/  /ocd-treatment/  /adhd-treatment/
/insomnia-treatment/  /panic-disorder-treatment/  /social-anxiety-treatment/  /pmdd-treatment/
/insurance/  /about/  /our-team/  /reviews/  /careers/  /faqs/  /blog/  /contact-us/  /get-started/
/tms-intake-form/  /psych-med-management-intake-form/  /therapy-intake-form/
/privacy-policies/  /hipaa-policy/  /terms-of-service/  /acceptable-use-policy/
```

### Performance & accessibility targets
- Lighthouse ≥ 95 for Performance, SEO, Accessibility, and Best Practices on mobile.
- LCP < 2.5 s · CLS < 0.1 · INP < 200 ms.
- WCAG 2.2 AA: color contrast, keyboard navigation, visible focus states, labeled form fields, skip link, `prefers-reduced-motion` support.

---

## 7. Content & compliance rules

- **Hero photo license:** "Sunset, Boston" by Sayamindu Dasgupta ([Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Sunset,_Boston_(7271272646).jpg)), **CC BY-SA 2.0**. The credit line in the footer is required; keep it as long as this photo is used. Files: `assets/images/boston-charles-river-sunset-*.webp` (desktop 900/1600/2400 + mobile portrait crop).
- **Start from existing copy**, then synthesize, cut, and rewrite it into short, scannable blocks.
- **FDA wording:** use **"FDA-cleared"** for TMS. The live site mixes "approved" and "cleared".
- **Outcome stats** may appear only as published research, with citations and the label *"Published research, not clinic-specific outcomes."* Have the client verify them before launch:
  - 58–83% response; 28–62% remission (Sackeim et al., 2020, observational registry)
  - Remission, active vs sham: 14.1% vs 5.1% (George et al., 2010)
  - 62.5% maintained response over 12 months (Dunner et al., 2014)
- No guarantees or cure claims. Use "may help" and "many patients" language.
- Quote reviews verbatim with their attribution; get the client's permission for any testimonial not taken from Google.
- Fix typos found on the live site ("accomodating", "inatke", "an wonderful") everywhere except inside verbatim review quotes.

### Team (for the homepage strip and the Our Team page)
**Clinical:** Omar Haque, MD · Sherley Boisvert, MSN, PMHNP-BC · Jaeyoung Han, MSN, PMHNP-BC · Saleema John, M.M.S., PA-C · Holly Kalinay, MSN, PMHNP-BC · Kate Krummenacher, DNP, PMHNP-BC · Anna Grace Moraitis, MSN, PMHNP-BC · Maxwell Schoenfeld, MSN, PMHNP-BC · Alexandria Turner, LPC
**TMS team:** Taylor Bartels, B.A. · Elio Elhosri, B.A.
**Office:** Lady Isleta, PTRP · Loida Vidania, PTRP · Jason Palomo · Kristina Belarmino, R.Ph. · Arabella Ulrich

---

## 8. Open items to request from the client

- [x] Brand guide (palette + Montserrat): received
- [x] Provider headshots and office photos: received
- [ ] SVG logo (nice to have)
- [ ] **Media outlets/logos** that have featured Dr. Haque (for the homepage "featured in" strip; add them to `$credibility` in `includes/config.php`)
- [ ] Names/credentials for the new headshots **Lisa Napoli** and **Caitlin** (not on the current site, so not shown yet)
- [ ] Final telehealth state list per service
- [ ] Final accepted insurance list (is Anthem accepted? which plans cover TMS only?)
- [ ] Dr. Haque's full bio: publications, media mentions, awards
- [ ] HubSpot portal ID and form IDs for the TMS, Med Management, and Therapy forms
- [ ] Google Business Profile link, rating, and review count; the client's backlog of testimonials
- [ ] Sign-off on the research statistics and their citations

---

## 9. Build roadmap

1. ✅ README / brief (this file)
2. ✅ Homepage: `index.php` + Tailwind build, all sections in §5, full SEO (§6)
3. ⏭ TMS landing page (highest priority after the homepage)
4. Medication Management and Therapy landing pages
5. Insurance, About / Our Team, Conditions, FAQ, Reviews, Contact, Careers, Blog
6. 301 redirect map, XML sitemap, robots.txt, Search Console and GA4 setup
