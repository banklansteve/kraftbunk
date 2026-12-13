# Decisions

Living log of choices that override or clarify `docs/PROJECT_BRIEF.md` and `docs/PROCESS_FLOW.md`. Newest entries first.

## 2026-12-13 — Landing promises in the legal pages

**Decision:** Privacy, Terms, Review policy and the DPA must repeat every public promise and statement of fact made on the landing page, including the six “we will never” items and the data claims. They are still not solicitor-reviewed full legal documents. Those wait until paid billing.

**Why:** The Trust & data band, FAQ, pricing and tax copy are public commitments. The linked policy pages have to say the same things.

**Overrides:** The 2026-12-13 “Public footer pages” note that those pages are stubs.

## 2026-12-13 — Trust & data hosting copy

**Decision:** The landing Trust & data section says records sit in UK or EU data centres, matching the brief’s intent. Hosting region is not locked yet. Confirm before launch. Do not add ICO, ISO, or other certification badges until they are true.

**Why:** The section needs honest UK data-protection copy now. The brief still lists hosting as a London or EU region when chosen.

## 2026-12-13 — Public footer pages

**Decision:** The shared `SiteFooter` links to short About, Contact, Privacy, and Terms pages. Those pages are stubs, not full legal documents.

**Why:** The landing footer in the mock needs those destinations. Full privacy and terms copy waits until paid billing. Product links point at home-page anchors so they still work from guest pages.

## 2026-12-06 — Frontend foundation

**Decision:** Laravel Breeze with the Inertia Vue stack, TypeScript, ESLint, and Prettier. Tailwind CSS 3.4, because Breeze 2.4 scaffolds that version. The UI font is Figtree.

**Why:** This matches the requested Breeze stack. The Laravel 13 skeleton starts on Tailwind 4, and Breeze still installs Tailwind 3 with its own Vite and PostCSS setup. Staying on that setup keeps the generated auth screens and the new components on one stylesheet.

**Colour use:** Brand teal and accent amber are the only brand colours. Buttons use `brand-700` with white text so the contrast meets WCAG AA. Amber buttons use dark text.

## 2026-12-06 — Local URL

**Decision:** The local site is `https://kraftbunk.dev`.

**Why:** Founder request. Laragon already serves other projects on `.dev` hostnames. Browsers force HTTPS on `.dev`, so the site has a local certificate trusted on this PC, matching `naijasquare.dev`.

**How:** Apache virtual hosts in Laragon point at `C:/laragon/www/KraftBunk/public`. The hosts file maps `kraftbunk.dev` to `127.0.0.1`.

## 2026-12-06 — Which document wins

**Decision:** `docs/PROJECT_BRIEF.md` sets phase order and what is in or out of scope. `docs/PROCESS_FLOW.md` sets the core loop and how each screen should behave. When they disagree, the brief's phase order wins.

**Example:** The process flow lists expense capture and a tax pot in the first development pass. The brief places those in Phase 3. They stay in Phase 3 until the founder pulls them forward.

**Core loop to optimise:** Job, then invoice, then a verified review.

## 2026-12-06 — Application stack

**Decision:** Laravel, Vue 3 (Composition API, `<script setup>`), Tailwind CSS, and Inertia.js.

**Overrides:** Section 9.1 of the project brief, which suggested Next.js, TypeScript, and Supabase.

**Why:** Founder instruction on 6 December 2026. Local development is Laragon at `C:\laragon\www\KraftBunk`. The Git remote is `https://github.com/banklansteve/kraftbunk.git`.

**Consequences:**

- Tenant isolation is enforced in Laravel with policies, form requests, and a global scope on `user_id`. Tests must prove one user cannot read or write another user's rows. Postgres row-level security from Section 11 does not apply while the database is MySQL or MariaDB.
- Authentication, file storage, queues, mail, and scheduled jobs use Laravel. Public profile pages are server-rendered so they stay indexable.
- Money stays integer pence. UK tax rates, mileage rates, invoice rules, and trade presets stay in config files, never hard-coded in logic.
- Layout follows Laravel: `app/`, `resources/js/`, `routes/`, `database/migrations/`, plus `docs/` and versioned UK config.
- Phase 0 in Section 15 means a Laravel app with Inertia, Vue 3, Tailwind, auth, the business profile, the money module and its tests, and a PWA manifest. Do not scaffold Next.js or Supabase.
- Vue pages use the template, then script, then style order. Validate with form requests. Style with Tailwind. Layout is mobile-first.

**Assumption:** The database is MySQL or MariaDB through Laragon. Revisit this if the app moves to Postgres.
