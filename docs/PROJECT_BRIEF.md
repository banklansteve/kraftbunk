# PROJECT BRIEF: UK Tradesperson & Sole Trader Toolkit (PWA)

> **Version:** 0.1 (draft) | **Date:** 6 December 2026 | **Owner:** Steve (solo founder)
> **Working name:** TBC (referred to as "the App" throughout)
> **Purpose of this file:** Background, product scope, feature specifications, compliance constraints and build guidance for AI coding agents (Cursor). Treat this as the source of truth for *what* and *why*. Where it says "suggested", the technical choice is a default that can be changed if there is a good reason.
>
> **Stack override (6 December 2026):** Build with Laravel, Vue 3, Tailwind CSS, and Inertia.js. Section 9.1's Next.js and Supabase suggestion is not the stack. See `docs/DECISIONS.md`. User journeys are in `docs/PROCESS_FLOW.md`.

---

## 0. How to use this document (instructions for Cursor / AI agents)

1. Read the whole document before generating code. Do not build features marked **Deferred** or **Non-goal**.
2. Build in the phase order in Section 15. Finish and test one vertical slice at a time (database, API, UI, tests) before starting the next.
3. Prefer boring, well-supported technology. This is a solo-founder project with a budget under £100 at launch, so favour free tiers, managed services and few moving parts.
4. **Mobile-first.** The primary user is a tradesperson on a phone, often on poor signal, with dirty hands, in a hurry. Design every screen for one-handed thumb use first, desktop second.
5. **Privacy by design.** Collect the minimum personal data, isolate every user's data, and never expose another user's records. Security rules in Section 11 are mandatory, not optional.
6. When a requirement is ambiguous, choose the simplest option, write the assumption into `docs/DECISIONS.md`, and continue. Do not stall.
7. Keep all UK-specific rules (tax rates, thresholds, invoice requirements, mileage rates) in a **config/data file**, never hard-coded in logic, because they change yearly.
8. Nothing in the App may present itself as tax, legal or accounting advice. Use "estimate" wording and the disclaimers in Section 10.

---

## 1. Product summary

### 1.1 One-line pitch
A fast, mobile-first toolkit that helps UK tradespeople and sole traders **get paid faster, prove their work, build a verified reputation, and stay ahead of tax**, from a single app that works on any phone.

### 1.2 The problem
Self-employed tradespeople (electricians, plumbers, builders, painters, cleaners, gardeners, mobile mechanics, handymen and similar) typically:

- Run their business from WhatsApp, a notes app and paper receipts.
- Send invoices late, inconsistently, or not at all, and chase payment awkwardly by text.
- Struggle to prove what work was done, and when, if a customer disputes it.
- Depend on word of mouth and pay for lead platforms, or have no verifiable online reputation.
- Have no running view of how much tax to set aside, and get surprised at Self Assessment.
- Face a shift to **Making Tax Digital for Income Tax (MTD for IT)**, which requires digital records and software for sole traders and landlords above income thresholds (see 1.5).

### 1.3 The solution (our wedge)
Existing tools split into (a) heavy job-management and accounting suites and (b) lead marketplaces. We are neither. The App is a **lightweight "proof of work + get paid + tax-ready" tool** with a built-in verified reputation layer:

1. **Log a job in seconds** (customer, notes, before/after photos, timestamps).
2. **Quote and invoice in about 60 seconds**, with a payment link and automatic polite chasers.
3. **Send a verified review request** by WhatsApp link, tied to that specific job.
4. **Public profile page** (with QR code) showing verified reviews and work photos.
5. **Tax pot tracker, expense capture and MTD-ready exports** so records are always clean.

### 1.4 Why not a marketplace
A two-sided booking marketplace is crowded (Checkatrade, MyBuilder, Rated People, Bark, TaskRabbit), has a cold-start problem, carries dispute and liability risk, and needs human moderation. This product serves tradespeople directly with a subscription tool and requires no customer-side supply and demand matching.

### 1.5 Timing tailwind: Making Tax Digital for Income Tax
- MTD for Income Tax became mandatory for sole traders and landlords with qualifying income over **£50,000 from 6 April 2026**.
- The threshold drops to **£30,000 from 6 April 2027** (roughly a million additional people), then **£20,000 from 6 April 2028**. The threshold is judged on the tax return from two years earlier (for example the 2025/26 return determines whether someone must join in April 2027).
- Affected people must keep digital records and use compatible software to send quarterly updates and a final declaration.
- **Our position:** In v1 the App produces clean, categorised, MTD-ready records and exports. It does **not** claim to be HMRC-recognised software. Direct submission is a later, separate decision (see Section 15 and Section 17).

---

## 2. Target users

### 2.1 Primary segment (launch focus)
Self-employed UK tradespeople, working alone or with one or two helpers, earning roughly £20,000 to £60,000 a year. They are the group moving into MTD in 2027 and 2028.

**Launch trade: [TBC, recommend choosing ONE: electricians or plumbers].** Focusing on one trade first sharpens templates, default line items, CIS handling and marketing. The data model must support multiple trades from day one (trade type is a field, not a code branch).

### 2.2 Personas

**Persona A: "Dave", self-employed electrician, 42**
- Works alone, phone-first, uses WhatsApp for everything.
- Pain: invoices pile up at weekends; customers pay late; unsure what to set aside for tax.
- Wants: send an invoice from the van in a minute, get paid, look professional.

**Persona B: "Amara", mobile cleaner and small-team lead, 34**
- Several recurring customers, some weekly.
- Pain: tracking who has paid; wants repeat-booking reminders; wants reviews to win new clients.
- Wants: recurring invoices, reminders, a public profile to share on social media.

**Persona C: "Tom", construction subcontractor under CIS, 51**
- Paid by contractors with 20% or 30% CIS deductions taken.
- Pain: reconciling deductions against monthly statements; MTD coming in 2027.
- Wants: CIS-aware invoices and a clean annual summary for his accountant.

### 2.3 Secondary users (no account needed)
**The customer** (the tradesperson's client). They never create an account. They interact only through tokenised web links: view a quote or invoice, pay, and leave a review.

---

## 3. Market context and competitors

| Category | Examples | What they do well | Our angle |
|---|---|---|---|
| Trade job and invoicing apps | Tradify, Fergus, Powered Now, Joist, Invoice2go | Scheduling, quotes, invoices | Heavier, pricier, built for teams; we are lighter and cheaper |
| Accounting software | FreeAgent, QuickBooks, Xero, Coconut, Countingup | Bookkeeping, MTD submission | Accountancy-first; we are job-first, with a tax pot and exports |
| Lead marketplaces and review sites | Checkatrade, MyBuilder, Rated People, Bark | Lead generation, trust badges | Expensive annual fees; we offer a verified profile as part of the tool |
| Payment tools | Square, SumUp, Zettle, Stripe links | Taking payment | Not job- or tax-aware |

**Positioning statement:** "Everything a one-person trade business needs between the job and the tax return, in one fast phone app, with a verified reputation built from your real jobs."

**Honest competitive note:** Invoicing alone is a commodity. Do not market or prioritise it as the differentiator. The differentiators are verified job-linked reviews, proof-of-work logging, the tax pot, the MTD-ready records and CIS support.

---

## 4. Business model

### 4.1 Revenue
Subscription (SaaS), billed monthly or annually via Stripe.

| Plan | Price (indicative, test before locking) | Includes |
|---|---|---|
| **Free** | £0 | Limited volume: for example 5 invoices per month, 10 active jobs, basic profile with App branding |
| **Pro** | About £7 per month (or about £70 per year) | Unlimited jobs and invoices, payment reminders, verified review requests, public profile, tax pot, expenses and mileage, exports, branding removed |
| **Pro+ (later)** | About £12 to £15 per month | CIS module, multi-user helper access, MTD submission (if built) |

### 4.2 Target economics
- Founder income target: **about £2,000 per month**. At £7 per month that is roughly **290 paying users** (before Stripe fees, which are small but real; model about 2% to 3% of revenue).
- Assume free-to-paid conversion of 3% to 8% of activated users and monthly churn of 4% to 7%. Plan for about 5,000 to 8,000 registered users to reach the target. These are planning assumptions to validate, not facts.

### 4.3 Costs (launch, under £100)
- Domain: about £10 to £15 per year.
- Hosting, database, auth and storage: free tiers (Vercel or Cloudflare Pages, Supabase free tier in a London or EU region).
- Transactional email: free tier.
- Business registration: sole trader is free; a limited company costs a one-off Companies House fee (check current amount).
- ICO data protection fee: roughly £50 per year depending on tier (verify on the ICO site).
- Apple Developer Programme (about £79 per year) only if and when a native wrapper is published. **Deferred.**

### 4.4 Costs that scale (watch these)
- SMS (if used), image storage, AI receipt extraction calls, and email volume. Add per-user usage limits and track cost per active user from the start.

---

## 5. Scope

### 5.1 MVP (Phase 1 and 2): must ship before charging
Auth and onboarding; customers; job log with photos; quotes; invoices and receipts (paid status); payment details and links; reminders; verified review requests via WhatsApp link; customer-facing job and invoice page; public profile and QR code; PWA install and basic offline support; free and Pro billing.

### 5.2 V1 (Phase 3): the retention and differentiation layer
Tax pot tracker; expenses with receipt capture; mileage log; MTD-ready export; service-due reminders; credentials vault; recurring invoices.

### 5.3 Later (Phase 4)
CIS module; helper/team access; Stripe-powered customer card and open-banking payments; native wrapper (Capacitor) for app stores; optional MTD API submission; Google review deep links; accountant share link.

### 5.4 Non-goals (do not build)
- A customer-facing marketplace, lead generation or booking engine.
- Full scheduling and dispatch, staff rota, GPS tracking, stock and materials management.
- Full double-entry bookkeeping or payroll.
- In-app chat. (Communication happens on the user's own WhatsApp, SMS or email.)
- Holding or moving customer funds ourselves. All payments go through a regulated provider (Stripe or direct bank transfer).
- WhatsApp Business API in v1. (Use click-to-chat links; see 6.8.)

---

## 6. Core feature specifications

Each feature lists purpose, user stories, behaviour, key data, and acceptance criteria (AC). Priority tags: **[MVP]**, **[V1]**, **[LATER]**.

### 6.1 Authentication and onboarding [MVP]

**Purpose:** Get a new user to their first sent invoice or review request within 10 minutes.

**Behaviour**
- Sign up with email (magic link or password) and optionally Google sign-in. No phone-number-only accounts in v1.
- Onboarding wizard (max 5 short steps, skippable where possible):
  1. Business name and trade type (select; "Other" allowed).
  2. Contact details (phone, email, optional address; this appears on invoices).
  3. Business type: sole trader or limited company; VAT registered (yes/no, optional VAT number); CIS subcontractor (yes/no).
  4. Payment details: bank account name, sort code, account number (for the invoice footer), optional payment link later.
  5. Logo upload (optional) and brand colour (optional).
- Pre-populate default service line items for the chosen trade (editable).
- Prompt to install the PWA to the home screen after the first successful action (not on first load).

**AC**
- A new user can finish onboarding on a 360px-wide screen without horizontal scrolling.
- Skipping optional steps never blocks use; missing mandatory invoice fields are requested at the moment of first invoice creation.
- Bank details are stored encrypted at rest and never shown in logs.

### 6.2 Customers [MVP]

**User stories**
- As a tradesperson, I can add a customer in under 15 seconds with only a name and one contact method.
- I can pick a customer from a searchable list, with recent customers first.

**Data:** name (required), mobile, email, address(es) (job sites can differ from billing address), notes, `marketing_consent` flag (default false), `customer_type` (private or business), business name (optional), created and updated timestamps.

**AC**
- Phone numbers are normalised to E.164 (+44...) when stored, but displayed in UK format.
- Deleting a customer with linked invoices is blocked; the user is offered "archive" instead. A separate GDPR erasure/anonymise flow exists (see 10.1).
- Customer data is never used for the App's own marketing.

### 6.3 Job log and proof of work [MVP]

**Purpose:** The system of record for work done; the source for invoices, reviews, service reminders and dispute evidence.

**User stories**
- I can create a job linked to a customer with title, site address, description, and status.
- I can attach photos (before, during, after) and notes with automatic timestamps.
- I can see all jobs in a simple list filtered by status and date.

**Statuses:** `enquiry` > `quoted` > `booked` > `in_progress` > `completed` > `invoiced` > `paid` (plus `cancelled`). Status changes are logged with timestamps.

**Data:** job id, user id, customer id, title, description, site address, status, scheduled date (optional), completed date, estimated value, tags, created and updated timestamps. Child records: `job_photos` (storage path, caption, label before/during/after, taken_at, optional EXIF stripped of location by default), `job_notes` (text, created_at).

**Behaviour and constraints**
- Photos are compressed client-side before upload (target 1600px max edge, ~80% quality) to protect storage and bandwidth.
- GPS/location metadata is stripped from photos by default. A user-controlled setting can retain it for the user's private records only; it is never shown on public pages.
- Photo and note timestamps are server-set (not editable) so they can serve as proof.
- Works offline: a job and photos can be created with no signal and sync later (see 9.4).

**AC**
- A job with five photos can be created on a throttled 3G connection without data loss.
- Edits to notes keep a visible history; original timestamps are preserved.

### 6.4 Quotes [MVP]

**User stories**
- I can build a quote from saved line items or free text, add notes and validity period, and send it by link.
- The customer can view the quote on a web page and tap **Accept** (records timestamp, IP-derived region only, no tracking beyond necessity) or **Ask a question** (opens the user's reply channel).
- An accepted quote converts to a job and then an invoice with one tap (optionally with a deposit).

**Data:** quote number (sequential per user), customer, job, line items (description, quantity, unit price, VAT rate), subtotal, VAT, total, validity date, status (`draft`, `sent`, `viewed`, `accepted`, `declined`, `expired`), accepted_at.

**AC**
- Quote totals reconcile to the penny; use integer pence in the database, never floating point.
- A quote link is tokenised, unguessable, and revocable by the user.

### 6.5 Invoices and receipts [MVP]

**Purpose:** Fast, professional, legally sound invoices; a "receipt" is the invoice marked paid (no separate document type in v1, but a downloadable "Paid" receipt PDF is generated from the paid invoice).

**User stories**
- I can create an invoice from a job or quote in under 60 seconds, send it by WhatsApp, SMS or email, and download a PDF.
- I can record full or partial payments (method, date, amount) and the invoice status updates automatically.
- I can issue deposit invoices and a final balance invoice.

**Mandatory invoice content** (config-driven; verify against current GOV.UK guidance before launch)
- The word "Invoice"; unique, sequential invoice number (no gaps; per user, configurable prefix).
- Invoice date and date of supply (or tax point).
- Supplier name (trading name or legal name), address and contact details; company registration details if a limited company.
- Customer name and address.
- Description of the goods or services, quantity and unit price.
- Totals; VAT breakdown and the supplier's VAT number if VAT registered.
- Payment terms, due date, accepted payment methods and bank details.
- For CIS-affected invoices: gross, materials, labour, CIS deduction and net payable (see 6.15).

**Data:** invoice number, status (`draft`, `sent`, `viewed`, `part_paid`, `paid`, `overdue`, `void`), issue date, due date, line items, totals in pence, VAT breakdown, notes, payment terms, linked job/quote/customer, `payments` child table (amount, method, paid_at, reference), PDF storage path, `public_token`.

**Behaviour**
- Voiding an invoice keeps its number and marks it void; deletion of issued invoices is not allowed (audit integrity).
- Statuses update automatically (for example `overdue` when past due date with balance > 0).
- Invoice template customisable (logo, colour, footer text) but always includes mandatory fields.

**AC**
- Generated PDF is a valid A4, accessible (selectable text), and under 300 KB for a typical invoice.
- Invoice numbers are generated atomically in the database to avoid duplicates under concurrency.
- Sending by WhatsApp uses the share flow in 6.8 with a pre-filled message and the invoice link.

### 6.6 Payments and automatic chasers [MVP for reminders; LATER for card/open-banking]

**v1 payment options**
- Bank transfer details on the invoice and customer page, with a copy-to-clipboard button and a payment reference (the invoice number).
- Optional external payment link field (for example a Stripe payment link or SumUp link the user pastes in).
- "Mark as paid" with method and date.

**Reminders**
- Schedule: before due date (optional), on due date, then +3, +7 and +14 days overdue (user-configurable, on/off per invoice).
- Tone presets: friendly, neutral, firm. Messages are editable templates.
- Delivery: email sent by the App (from a shared verified sending domain, reply-to set to the tradesperson); WhatsApp and SMS reminders are generated as one-tap prompts for the user to send from their own phone (v1). Automated SMS is optional and usage-capped.
- Late payment interest and fees: **only** shown for business customers and only as an optional template clause; never applied automatically. Display a note that statutory late-payment rules apply to business-to-business debts, not consumers, and users should verify before charging.

**LATER:** Stripe Connect (card and pay-by-bank links) where Stripe holds the funds and compliance burden; the App never touches money. Webhooks update invoice status automatically.

**AC**
- A reminder is never sent for a paid, void or disputed invoice.
- Every automated message includes the tradesperson's name, invoice number, amount, and an opt-out/stop link for the customer.

### 6.7 Verified reviews [MVP]

**Purpose:** A trustworthy review system tied to real jobs, usable instantly via WhatsApp.

**Flow**
1. After a job is marked `completed` (or an invoice is `paid`), the user taps **Request review**.
2. The App generates a unique, single-use, unguessable review link bound to that job.
3. The user shares it via WhatsApp (click-to-chat link, see 6.8), SMS or email.
4. The customer opens the link (no account), sees the tradesperson's name and job summary, gives a 1 to 5 star rating, a short text review (min 10, max 1,000 characters), optional photos, and confirms they are the customer.
5. The review is stored **immutably** (a customer cannot edit it after submission; a customer may request removal via a documented process; the tradesperson cannot edit or delete it).
6. The tradesperson can post **one public reply** per review and can **flag** a review for platform moderation (with a reason).
7. Reviews appear on the public profile with a "Verified job" badge, job category and month/year (no addresses).

**Anti-fraud and legal safeguards**
- Review links are single-use and expire (default 60 days). Only one review per job.
- A tradesperson cannot create reviews for themselves; the review endpoint rejects submissions from the owner's session and flags suspicious patterns (same device or IP across many reviews, bursts, identical text).
- **No review gating:** the App must request reviews from **all** completed-job customers equally; never offer a mode that sends requests only to happy customers, and never allow deleting negative reviews. UK consumer law now prohibits fake reviews and misleading review practices; reviews must be genuine, and the platform should be transparent about how they are collected and displayed.
- Display the collection method on the profile ("Reviews are collected only from customers of logged jobs. Traders cannot edit or remove reviews.").
- Moderation: a minimal internal admin view to handle flags and removal requests (abusive content, personal data, mistaken identity). Log every moderation action.

**Data:** `review_requests` (token hash, job id, expires_at, used_at, channel), `reviews` (job id, rating, body, reviewer display name (first name + initial), photos, created_at, status `published|flagged|removed`), `review_replies`.

**AC**
- Tokens are stored hashed; the plain token appears only in the link.
- A review can be completed on a 360px screen in under 60 seconds.
- Average rating and count are computed server-side and cached.

### 6.8 WhatsApp sharing (no WhatsApp Business API in v1) [MVP]

**Mechanism**
- Use the Web Share API where available (opens the OS share sheet, including WhatsApp).
- Fallback: a **click-to-chat deep link** `https://wa.me/<E164_number_without_plus>?text=<URL-encoded message>`; if the customer's number is unknown, `https://wa.me/?text=...` opens the contact picker inside WhatsApp.
- Messages are generated from templates with merge fields (customer first name, trader name, link, amount, due date). The user always sees and can edit the message before sending.
- Message sends from the **user's own WhatsApp**, so no per-message cost, template approval or number verification is needed.

**Message templates (editable):** quote sent, invoice sent, payment reminder (3 tones), review request, service-due reminder, thank-you after payment.

**AC**
- Phone number formats (07..., +44 7..., 7...) are normalised correctly before building the link.
- The App never claims a message was *delivered*; it records "shared" (user tapped send flow) only.

### 6.9 Customer-facing job page [MVP]

One tokenised web page per job (no login) that shows, in a clean mobile layout:
- Quote (accept/decline), invoice (view, download PDF, pay instructions), before/after photos the user chooses to share, and a review request when applicable.
- A timeline of events (quote sent, accepted, work completed, invoice sent, paid).

**AC**
- Pages are `noindex` (never indexed by search engines).
- Tokens are long random strings, rate-limited, and revocable. No sequential IDs in URLs.

### 6.10 Public profile and QR code [MVP]

**Purpose:** Free marketing for the user and organic acquisition for the App.

**Content:** business name, trade(s), service area (town/region, not an address), short bio, logo, verified review summary and list, selected work photos (user opts in per photo), credentials/badges (see 6.14), contact buttons (WhatsApp, call, email), "Request a quote" link opening WhatsApp with a pre-filled message.

**URL:** `/p/<slug>` (user-chosen, unique, profanity-checked).

**QR code:** downloadable PNG/SVG and a printable A6 card/van-sticker PDF.

**SEO:** server-rendered; structured data (schema.org `LocalBusiness` with `aggregateRating` only from genuine, displayed reviews); unique titles and meta descriptions; sitemap. Respect user control: profile can be set to hidden.

**AC**
- Profile loads under 2 seconds on a mid-range phone on 4G.
- Only data the user has explicitly marked public appears. Customer names show as first name plus initial only.

### 6.11 Expenses, receipt capture and mileage [V1]

**Expenses**
- Add an expense by taking a photo of a receipt. An optional AI extraction step proposes supplier, date, total, VAT; **the user must confirm** before saving. Store the original image.
- Categories (config-driven) aligned to Self Assessment self-employment categories (for example cost of goods/materials, travel, premises, admin, advertising, professional fees, other).
- Link an expense to a job (optional) for job profitability.

**Mileage**
- Log trips (date, from, to, miles, purpose, optional linked job). Calculation uses configurable approved rates (currently 45p per mile for the first 10,000 miles in a tax year, 25p after, for cars and vans; verify yearly).

**AC**
- Expenses and mileage can be exported by tax year.
- Duplicate receipt detection (same date, amount, supplier) warns the user.
- AI extraction has a per-user monthly cap and fails gracefully to manual entry.

### 6.12 Tax pot tracker [V1]

**Purpose:** Answer "How much should I be setting aside?" with a running, plain-English estimate.

**Behaviour**
- Inputs: income received (from paid invoices), allowable expenses and mileage, tax year, and a few settings (sole trader, Scotland or rest of UK, other income optional, student loan plan optional).
- Output: estimated profit to date, estimated income tax, Class 4 National Insurance, and a suggested "set aside" amount and percentage. Show a clear "this is an estimate" banner.
- Show key dates: payments on account and Self Assessment deadlines, and MTD quarterly update dates for users in scope.
- Rates, thresholds and bands live in `config/uk-tax/<tax-year>.json` and are reviewed every April. Do not hard-code them.

**AC**
- Calculation logic has unit tests with documented worked examples.
- The UI never says "you owe"; it says "estimated" and links to GOV.UK.
- If config for the current tax year is missing, the feature disables itself with a message rather than guessing.

### 6.13 MTD-ready records and export [V1]

**Behaviour**
- Maintain digital records of income and expenses by date, category and period, aligned to MTD quarterly periods (6 April to 5 July, 6 July to 5 October, 6 October to 5 January, 6 January to 5 April, or the user's chosen calendar-quarter option, as supported by HMRC).
- Quarterly summary view (income, expenses by category, net) with a "ready to review" status.
- Exports: CSV and XLSX of transactions and quarterly summaries; PDF summary for accountants; **accountant share link** (read-only, time-limited, revocable) in LATER.
- Show whether the user is likely in scope for MTD based on their stated qualifying income, with a link to GOV.UK's eligibility checker. Wording must be informational only.

**Explicit constraint:** The App must **not** describe itself as "MTD compatible" or "HMRC recognised" unless and until it is formally recognised by HMRC. Use "MTD-ready records" and "works with your accountant or bridging software".

**AC**
- Export reconciles exactly with on-screen totals.
- Every transaction in the export includes date, description, category, amount in pounds and pence, and source (invoice, expense, mileage).

### 6.14 Credentials vault [V1]

- Users add credentials (insurance, Gas Safe, NICEIC, NAPIT, DBS, CSCS, qualifications) with type, number (optional), issuer, expiry date and document upload.
- Expiry reminders (30 and 7 days before).
- Public profile can show a credential badge. By default badges are **"self-declared"**. Where a public register link exists (for example Gas Safe Register), offer a "check this register" link; never display "verified" unless an actual verification step has taken place.

### 6.15 CIS support [LATER, Phase 4]

- Settings: user is a CIS subcontractor; deduction rate (0%, 20%, 30%) per contractor.
- CIS-aware invoices: separate labour and materials; compute deduction on labour only (materials excluded as per CIS rules; verify current rules); show gross, deduction, net payable.
- Record contractor monthly CIS statements and reconcile deductions with invoices; produce an annual CIS deduction summary for Self Assessment.
- Note: the VAT domestic reverse charge can apply in construction; show a prompt and link to GOV.UK, and do not attempt full automation in v1 of this module.

### 6.16 Service-due and repeat-business reminders [V1]

- On a completed job, the user can set "service due in N months/yearly" (boiler service, gas safety check, electrical inspection, gutter clean, regular cleaning).
- The App creates a reminder for the **tradesperson** (push/email) with a one-tap WhatsApp message to the customer.
- **Consent rule:** These are marketing-adjacent. Store a per-customer `marketing_consent` flag; the App shows a warning if consent is not recorded, and by default only prompts the user (the user sends from their own phone). The App does not send these automatically to customers without recorded consent.

### 6.17 Recurring invoices [V1]

- Weekly, fortnightly, monthly or custom schedule for regular customers (cleaners, gardeners, landlords).
- Draft-then-approve option, or auto-send option; failed or skipped runs are visible.

### 6.18 Notifications [MVP basic; V1 expanded]

- In-app notification centre plus email. Web push (where supported; on iPhone only after PWA install).
- Events: quote viewed/accepted, invoice viewed, invoice overdue, review received, credential expiring, tax pot milestones, subscription events.
- Per-event on/off settings; sensible defaults; quiet hours.

### 6.19 Account, billing and settings [MVP]

- Subscription via Stripe Checkout and Customer Portal (upgrade, downgrade, cancel, invoices). Webhook-driven plan state; free plan limits enforced server-side.
- 14-day Pro trial without a card (optional; test).
- Data export: user can download all their data (JSON/CSV and files) at any time.
- Account deletion: soft-delete with a 30-day recovery window, then permanent purge of personal data. Retain minimal billing records as legally required.
- Settings: business profile, invoice defaults and numbering, templates, tax settings, notification preferences, connected payment link, language (English UK only in v1; build with i18n hooks).

### 6.20 Internal admin (minimal) [MVP]

- Protected admin area (separate role) for: viewing flagged reviews and acting on them, user lookup for support, feature flags, usage and cost dashboard, manual plan override. All admin actions are audit-logged. No bulk access to user business data beyond what support needs; access is time-boxed and logged.

---

## 7. UX principles and key user flows

### 7.1 Principles
1. **Speed over completeness.** Every common task (new job, new invoice, request review) is reachable in 3 taps or fewer from the home screen and completable in under a minute.
2. **Thumb zone first.** Primary actions in the bottom third of the screen; large tap targets (minimum 44x44 px); bottom navigation bar.
3. **Plain English.** No accounting jargon without a one-line explanation. UK spelling and currency (£), UK date format (DD/MM/YYYY).
4. **Forgiving and offline-tolerant.** Never lose data on a dropped signal. Show sync state clearly ("Saved on this phone, will upload when online").
5. **Professional output.** Documents the customer sees (quotes, invoices, review page, profile) must look clean and trustworthy, even on the Free plan.
6. **Accessible.** Target WCAG 2.2 AA: contrast, focus states, labels, screen-reader support, no colour-only meaning, respects reduced motion and system font size.
7. **Progressive disclosure.** Hide advanced fields (VAT, CIS, deposits) until relevant to the user's settings.

### 7.2 Navigation (suggested)
Bottom tabs: **Home** (today's snapshot and quick actions) | **Jobs** | **Money** (invoices, payments, expenses, tax pot) | **Reviews and Profile** | **More** (customers, settings, credentials, exports).
A persistent floating "+" opens quick actions: New job, New invoice, New quote, Add expense, Request review.

### 7.3 Home screen
- Money snapshot: unpaid total, overdue total, paid this month, tax pot estimate.
- "Needs attention" list: overdue invoices, quotes not yet viewed, jobs awaiting invoice, reviews pending, expiring credentials.
- Quick actions.

### 7.4 Key flows (acceptance-level descriptions)

**Flow A: First-time user to first invoice**
Sign up > onboarding (business basics) > create customer (name + phone) > create invoice (pick default line item, quantity, price) > preview > share via WhatsApp. Target: under 5 minutes.

**Flow B: Job to paid to reviewed**
New job > add before photos > mark completed + add after photos > create invoice from job > share invoice > customer pays (bank transfer) > user marks paid (or payment webhook later) > App prompts "Request a review?" > share review link via WhatsApp > customer submits review > profile updates.

**Flow C: Quote accepted to deposit to final invoice**
Create quote > send link > customer accepts > job auto-created > deposit invoice generated > on completion, balance invoice generated showing deposit already paid.

**Flow D: Chasing a late payment**
Invoice becomes overdue > notification to user > one-tap send reminder (template, tone) > reminder logged on the invoice timeline > if paid, remaining reminders cancel.

**Flow E: Quarter-end**
Notification "Quarter ends soon" > open quarterly summary > check uncategorised items > export CSV/PDF > mark quarter as reviewed.

**Flow F: Customer view (no account)**
Open link from WhatsApp > see quote/invoice/payment instructions > optionally accept quote > after completion, open review link > submit review > see confirmation page (with soft, non-intrusive "Trades people can use this too" link to the App; no tracking beyond necessary).

---

## 8. Data model (logical)

> Money is stored as **integer pence**. All tables carry `id` (UUID), `created_at`, `updated_at`. Every user-owned table includes `user_id` (owner) and is protected by row-level security (Section 11). IDs exposed in public URLs are random tokens, never sequential.

**users / profiles**: id, email, display_name, business_name, trade_type, business_type (sole_trader|limited_company), phone, address fields, vat_registered (bool), vat_number, cis_subcontractor (bool), slug, logo_path, brand_colour, bank details (encrypted), invoice_prefix, next_invoice_number, plan (free|pro|pro_plus), stripe_customer_id, tax_settings (jsonb), notification_prefs (jsonb), locale (default en-GB), currency (default GBP), deleted_at.

**customers**: user_id, name, customer_type, business_name, mobile_e164, email, billing_address, notes, marketing_consent (bool), marketing_consent_at, archived_at.

**customer_addresses**: customer_id, label, line1, line2, town, postcode, notes.

**jobs**: user_id, customer_id, address_id, title, description, status, scheduled_at, completed_at, estimated_value_pence, tags[], service_due_at, service_interval_months.

**job_photos**: job_id, storage_path, label (before|during|after), caption, taken_at, is_public (bool), width, height.

**job_notes**: job_id, body.

**job_events** (timeline/audit): job_id, event_type, payload (jsonb), occurred_at.

**quotes**: user_id, customer_id, job_id, number, status, valid_until, subtotal_pence, vat_pence, total_pence, notes, public_token_hash, accepted_at.

**invoices**: user_id, customer_id, job_id, quote_id, number, status, issue_date, supply_date, due_date, subtotal_pence, vat_pence, total_pence, paid_pence, cis_deduction_pence, notes, terms, pdf_path, public_token_hash, voided_at, void_reason.

**line_items**: parent_type (quote|invoice), parent_id, description, quantity (numeric), unit_price_pence, vat_rate_bps, category (labour|materials|other), sort_order.

**payments**: invoice_id, amount_pence, method (bank_transfer|cash|card|cheque|other), paid_at, reference, source (manual|stripe).

**reminders**: invoice_id, scheduled_for, tone, channel (email|whatsapp_prompt|sms), status (scheduled|sent|skipped|cancelled), sent_at.

**review_requests**: job_id, token_hash, channel, expires_at, used_at, created_at.

**reviews**: job_id, review_request_id, rating (1-5), body, reviewer_name_display, photo_paths[], status (published|flagged|removed), created_at, moderation_notes.

**review_replies**: review_id, body, created_at.

**expenses**: user_id, job_id (nullable), date, supplier, description, category, amount_pence, vat_pence, receipt_path, extraction_meta (jsonb), confirmed_at.

**mileage_logs**: user_id, job_id (nullable), date, from_text, to_text, miles, vehicle_type, purpose, calculated_pence, rate_version.

**credentials**: user_id, type, issuer, number (nullable), expiry_date, document_path, show_on_profile (bool), verification_status (self_declared|verified), verified_at.

**templates**: user_id, kind (invoice|quote|message), channel, tone, body.

**recurring_invoices**: user_id, customer_id, schedule, next_run_at, template_payload (jsonb), auto_send (bool), status.

**notifications**: user_id, type, payload, read_at.

**audit_log**: actor_id, actor_role, action, entity_type, entity_id, metadata (jsonb), occurred_at (append-only).

**config tables or files** (versioned): tax_years (bands, allowances, NI rates), mileage_rates, expense_categories, trade_presets (default line items), invoice_requirements.

**Indexes to remember:** (user_id, status), (user_id, created_at), (invoice number unique per user), (slug unique), (token_hash unique).

> **Laravel note:** "Row-level security" in this section is implemented as application-level tenant isolation (policies and a `user_id` scope) while the database is MySQL or MariaDB. See `docs/DECISIONS.md`.

---

## 9. Technical architecture (suggested defaults)

### 9.1 Stack (change only with a good reason)

The founder has chosen the stack below. The original suggestion (Next.js, TypeScript, Supabase, Vercel) is retained only as history.

| Layer | Choice | Notes |
|---|---|---|
| Application | Laravel | Auth, queues, scheduler, storage, policies, form requests |
| Front end | Vue 3 + Inertia.js + Tailwind CSS | Composition API. Mobile-first. Public profile pages stay server-rendered for SEO |
| PWA | Web app manifest and a service worker | Installable, offline shell and queue |
| Database | MySQL or MariaDB via Laragon locally | Integer pence, UUIDs. Tenant isolation in Laravel, with cross-tenant tests |
| Hosting | Low-cost PHP host, London or EU region when chosen | Free or cheap tier at launch. Decision still open |
| Payments (subscriptions) | Stripe Billing + Customer Portal | Webhooks for plan state. Phase 2 |
| Email | A transactional provider with a verified domain | SPF, DKIM, DMARC. Provider still open |
| PDF generation | Server-side | Deterministic, accessible A4 PDFs |
| Image handling | Client-side compression; private storage with signed URLs | Strip EXIF location by default |
| AI (optional) | A vision-capable LLM API for receipt extraction, with strict caps | Behind a feature flag; user confirms results. Phase 3 |
| Monitoring | Error tracking and privacy-friendly analytics | No third-party ad trackers |
| Tests | PHPUnit (unit and feature), a browser end-to-end tool, a11y checks | CI via GitHub Actions |

### 9.2 Repository structure (Laravel)

```
/app                # Laravel application code and domain logic
/app/Domain/Money   # integer-pence helpers, rounding rules, VAT maths
/resources/js       # Vue 3 pages and components (Inertia)
/routes             # web, auth, public customer and profile routes
/database           # migrations, factories, seed data
/config/uk          # uk-tax/<year>.php, mileage rates, trade presets, expense categories
/docs               # this brief, DECISIONS.md, PROCESS_FLOW.md
/tests              # unit, feature, end-to-end
```

### 9.3 Money and calculations
- Integer pence everywhere. A single money module handles VAT (basis points), rounding (round half up per line then total, documented), and formatting.
- Unit-test every calculation, including edge cases (zero-rated, mixed VAT rates, deposits, CIS deduction, partial payments).

### 9.4 Offline and sync (PWA)
- Cache the app shell and static assets. Store drafts (jobs, notes, photos, expenses) in IndexedDB.
- Use an **outbox queue**: writes are queued locally with a client-generated UUID and idempotency key, then replayed when online. Conflict policy: last-write-wins on text fields, append-only on notes/photos/payments.
- Clearly show per-item sync status. Large photo uploads are resumable and compressed.
- Do not assume background sync works on iOS; sync when the app is opened and on connectivity events.
- Handle storage eviction: warn if offline data is unsynced for a long time.

### 9.5 PWA specifics and platform limits
- Manifest with icons, `display: standalone`, theme colour, shortcuts ("New invoice", "New job").
- iOS: web push only works after the user installs the PWA to the home screen (iOS 16.4+). Provide an in-app install guide for iPhone and Android.
- Contacts access is limited in browsers: customer entry is manual or via paste; consider the native wrapper later for contact import.
- Plan for a later **Capacitor wrapper** for App Store / Google Play (Phase 4), using the same codebase.

### 9.6 Background jobs
- Laravel scheduler for: reminder dispatch, overdue status updates, recurring invoices, credential expiry notices, review-link expiry, data purge after account deletion. All jobs are idempotent and logged.

### 9.7 Public vs private surfaces
- **Authenticated app:** `/app/**`, never indexed.
- **Public profile:** `/p/[slug]`, indexable, server-rendered with caching.
- **Customer pages:** `/c/[token]` (quote/invoice/job) and `/r/[token]` (review), `noindex`, rate-limited.
- **APIs:** versioned where exposed; all inputs validated with form requests; consistent error format.

### 9.8 Internationalisation readiness
Design for localisation even though v1 is UK-only: locale-aware formatting, currency and tax rules loaded from config, phone formatting library, and no hard-coded "UK-only" logic scattered through the code. (A sister product for another market may reuse the job log and review engine, so keep those modules independent of UK tax code.)

---

## 10. Legal, compliance and trust requirements

> These are product requirements, not legal advice. Have a solicitor or the ICO's guidance check the final policies before launch.

### 10.1 UK GDPR and data protection
- **Roles:** The tradesperson is the *controller* of their own customers' data; the App is a *processor* for that data and a *controller* for the tradesperson's own account data. Provide a clear privacy policy, terms of service and a data processing agreement (DPA) covering the processor role.
- **Data minimisation:** Collect only what is needed. Customer address and phone are optional unless the user needs them for documents.
- **Lawful basis and consent:** Account data (contract); customer contact data held by the user (user's legitimate interests/contract); marketing-style reminders require recorded consent (see 6.16).
- **ICO registration:** Register and pay the data protection fee before processing personal data; keep the registration current.
- **Data subject rights:** Provide tools for access/export, rectification, erasure and objection. A customer's review can be removed on valid request; invoices subject to legal retention are anonymised where erasure is not permitted.
- **Retention:** Default policy (configurable, documented): keep financial records for the period required by UK tax law (generally at least 5 years after the 31 January submission deadline for Self Assessment; verify), purge unused tokens and abandoned drafts, purge deleted accounts after 30 days except legally required records.
- **Sub-processors:** Maintain a public list (hosting, database, email, payments, analytics, AI provider) and sign DPAs. If any processing occurs outside the UK/EEA, document transfer safeguards.
- **Children and sensitive data:** The App is for business use by adults. Do not collect special-category data. Warn users not to store sensitive personal information in notes.
- **Breach process:** Documented incident response, with the 72-hour ICO notification obligation in mind.
- **Cookies and PECR:** Use essential cookies only where possible; if non-essential analytics or marketing cookies are added, implement a compliant consent banner. Electronic marketing messages require consent or a valid soft opt-in.

### 10.2 Reviews
- Follow UK rules on fake and misleading reviews (Digital Markets, Competition and Consumers Act 2024, and CMA guidance). Principles: genuine reviews only; no incentives that bias ratings without disclosure; no gating; no selective deletion; transparent collection method.
- Keep a documented review policy page and a removal-request process.

### 10.3 Financial and tax features
- Tax pot and exports are **estimates and records**, not advice. Required disclaimer text (use consistently): *"This is an estimate based on the information you've entered and published HMRC rates. It isn't tax advice. Check GOV.UK or speak to an accountant."*
- Not HMRC-recognised MTD software in v1 (Section 6.13). Do not make that claim.
- Payments: no custody of funds. Card and open-banking payments (later) are handled by a regulated provider. Take legal advice before introducing any feature that moves, holds or intermediates money.

### 10.4 Consumer-facing documents
- Quotes and invoices must not misstate consumer rights. Use neutral default terms; allow users to add their own terms.
- Late-payment interest options apply to business customers only and are never automatic.

### 10.5 Business registration and tax of the App's own business
- Register as a sole trader with HMRC (or incorporate later); keep records for the App's own income and expenses; consider VAT registration when turnover approaches the threshold (currently £90,000; verify). Obtain appropriate business insurance (for example professional indemnity and cyber) before charging customers, if budget allows.

---

## 11. Security requirements (mandatory)

1. **Tenant isolation:** Every user-owned model is scoped to the authenticated user. Policies restrict rows to the owner. Write automated tests that attempt cross-tenant reads and writes and must fail. (Postgres RLS was the original mechanism; Laravel policies and a global `user_id` scope are the mechanism on MySQL/MariaDB.)
2. **Public tokens:** Generate with a cryptographically secure RNG (at least 128 bits of entropy); store only hashes; set expiry and revocation; rate-limit lookups; return identical responses for invalid and expired tokens to prevent enumeration.
3. **Secrets and sensitive fields:** Environment variables for secrets; never commit them. Encrypt bank details and any identifiers at rest at the application level or with managed encryption; mask in UI and exclude from logs.
4. **Storage:** Private disks by default; signed, short-lived URLs; public profile images served from a separate public disk only when the user marks them public.
5. **Input validation and output encoding:** Validate all inputs server-side with form requests; sanitise user-generated text (reviews, notes, profile bios) to prevent XSS; use a strict Content Security Policy.
6. **Authentication:** Secure session handling, email verification, rate-limited login and magic-link requests, optional 2FA (Phase 3+).
7. **Abuse controls:** Rate limits on review submission, photo upload size and count, and message-generation endpoints; bot protection on public forms.
8. **Audit logging:** Append-only audit log for invoice voiding, review moderation, admin actions, data exports and deletions.
9. **Backups and recovery:** Daily backups (point-in-time recovery if the tier allows), a tested restore procedure, and a documented RPO/RTO that is realistic for a solo founder.
10. **Dependencies:** Automated dependency scanning and pinned versions; avoid unnecessary packages.
11. **Logging:** No personal data or secrets in logs; error tracking scrubs PII.

---

## 12. Metrics and analytics

Use privacy-friendly, first-party event tracking (no ad trackers). Track aggregate product events, never customer content.

| Metric | Definition | Target (initial, to validate) |
|---|---|---|
| Activation | New user sends first invoice, quote or review request within 24 hours | 40%+ |
| Time to first invoice | Signup to first sent invoice | Under 10 minutes median |
| Weekly active users | Users who create or update a job/invoice/expense in a week | Track trend |
| Review request rate | Completed jobs that get a review request | 50%+ |
| Review completion rate | Review requests that become reviews | 25%+ |
| Free to Pro conversion | Activated users who subscribe | 3% to 8% |
| Monthly churn | Paying users cancelling per month | Under 6% |
| Invoice-paid speed | Median days from sent to paid (tracked per user cohort) | Show improvement vs user baseline |
| Cost per active user | Infra + AI + messaging cost / active users | Under 10% of ARPU |

Events to instrument (minimum): signup, onboarding_step_completed, job_created, photo_uploaded, quote_sent, invoice_sent, invoice_paid_marked, reminder_prompted/sent, review_request_shared, review_submitted, profile_viewed, qr_downloaded, expense_added, export_generated, upgrade_started, upgrade_completed, cancel_started.

---

## 13. Go-to-market (low-budget, SEO and community led)

1. **Trade template pages (SEO):** Free, crawlable pages such as "Electrician invoice template UK", "Plumber invoice template", "CIS invoice template", "Quote template for builders". Each page offers a downloadable template and a "create this in the App in 60 seconds" call to action. Generate unique, genuinely useful content per trade; avoid thin duplicates.
2. **Public profile pages as a growth loop:** Every profile and review page carries subtle "Powered by [App]" branding on the Free plan, linking to sign-up. Pro removes it.
3. **Customer-side exposure:** The customer invoice and review pages include a small, non-intrusive link for tradespeople.
4. **Community:** Trade groups on Facebook, Reddit and forums (follow each community's rules, no spam); short practical videos (TikTok/YouTube Shorts/Instagram Reels) on getting paid faster, tax pots and MTD basics.
5. **MTD education content:** Plain-English guides tied to the April 2027 and April 2028 thresholds, with the tax pot and export features as the practical answer.
6. **Referral programme:** One free month of Pro for each referred user who sends an invoice.
7. **Partnerships (later):** Accountants and bookkeepers who want clients to keep tidy records; trade suppliers and trade-body newsletters.
8. **Launch plan:** Private beta with 10 to 20 tradespeople in the chosen trade; fix friction; then public launch with the SEO pages live.

---

## 14. Quality, testing and definition of done

**Definition of done (any feature)**
- Meets the acceptance criteria in this document.
- Unit tests for domain logic (money, tax, status transitions, token handling); feature tests for HTTP and tenant isolation; at least one end-to-end test for the main flow.
- Works at 360px width; passes automated accessibility checks and a manual keyboard check.
- Works offline where specified; tested on throttled network.
- No new secrets or PII in logs; security checklist (Section 11) reviewed.
- Documentation updated (`docs/DECISIONS.md` and any changed config).

**Test data and fixtures:** Provide realistic UK seed data (trades, addresses, VAT and non-VAT cases, CIS cases) and worked tax examples.

**Performance budget:** First load of the public profile under 2s on 4G; app shell interactive under 3s; image uploads resilient to poor signal.

---

## 15. Roadmap and build order (for Cursor)

> Build in this order. Each phase ends with a deployable, usable product. Interpret every step on the Laravel, Vue 3, Tailwind, and Inertia stack in `docs/DECISIONS.md`.

### Phase 0: Foundations (week 1)
- Laravel app, Vue 3, Inertia, Tailwind, CI, linting, environment setup.
- Auth (email and password, with magic link and Google able to follow), profiles, tenant-isolation pattern and cross-tenant tests.
- Money module and tests; config loader for UK rules; design tokens and base UI components; PWA manifest and shell.

### Phase 1: Core loop (weeks 2 to 5)
1. Onboarding and business profile (6.1).
2. Customers (6.2).
3. Jobs with photos and notes, offline outbox (6.3, 9.4).
4. Invoices with PDF generation, payments recording, WhatsApp/Share flow (6.5, 6.8).
5. Customer job/invoice page with tokens (6.9).
6. Verified review requests and review page; public profile and QR (6.7, 6.10).
7. Basic notifications and admin moderation view (6.18, 6.20).

**Milestone:** Private beta ready. A tradesperson can log a job, invoice, get a review and share a profile.

### Phase 2: Monetise (weeks 6 to 8)
- Quotes (6.4), reminders and chasers (6.6), Stripe subscriptions and plan limits (6.19), templates/message editor, data export and account deletion, privacy policy/terms/DPA pages, ICO registration, SEO template pages (Section 13).

**Milestone:** Public launch with Free and Pro plans.

### Phase 3: Retention and differentiation (weeks 9 to 14)
- Expenses and receipt capture (6.11), mileage, tax pot (6.12), MTD-ready exports (6.13), service-due reminders (6.16), credentials vault (6.14), recurring invoices (6.17), expanded notifications and 2FA.

**Milestone:** The App is the user's daily and quarterly record-keeping tool.

### Phase 4: Expansion (after traction)
- CIS module (6.15), helper access, Stripe Connect payments, accountant share link, Capacitor wrapper for app stores, Google review links, optional MTD submission (evaluate HMRC recognition effort vs. partnering with an existing MTD provider API).

---

## 16. Open decisions and assumptions

| # | Decision | Current assumption / recommendation | Owner |
|---|---|---|---|
| 1 | Launch trade | Choose ONE (electricians or plumbers recommended) | Founder |
| 2 | Product name and domain | TBC; check availability and trademarks before buying | Founder |
| 3 | Free plan limits | 5 invoices/month and 10 active jobs (test) | Founder |
| 4 | Pro price | About £7/month; test £5 to £9 | Founder |
| 5 | Business structure | Sole trader at launch; revisit incorporation with growth | Founder |
| 6 | AI receipt extraction | Feature-flagged, capped; evaluate cost per receipt | Founder |
| 7 | MTD submission | Not in v1; revisit after 100+ paying users | Founder |
| 8 | Native wrapper timing | After traction; Capacitor | Founder |
| 9 | Automated SMS | Optional, capped; email + user-sent WhatsApp first | Founder |
| 10 | Legal documents | Draft with a template service/solicitor review before public launch | Founder |
| 11 | Application stack | Laravel, Vue 3, Tailwind, Inertia. Recorded in `docs/DECISIONS.md` | Founder |
| 12 | Local database | MySQL or MariaDB via Laragon | Assumption |

---

## 17. Risks and mitigations

| Risk | Impact | Mitigation |
|---|---|---|
| Crowded invoicing market | Low differentiation | Lead with proof-of-work, verified reviews, tax pot, MTD-ready records; stay lightweight and cheap |
| High churn among sole traders | Revenue instability | Make the App daily-useful (jobs, tax pot, reminders); annual plan discount; fast onboarding |
| Personal data exposure (customer names, phones, addresses) | Legal and reputational harm | Tenant isolation, minimal collection, encryption, DPA, ICO registration, deletion tools, no PII in logs |
| Fake or gated reviews | Legal exposure, loss of trust | Job-tied single-use tokens, no gating, immutability, moderation, transparent policy |
| Claiming MTD compatibility or giving tax advice | Regulatory and trust issues | Strict wording rules (Sections 6.13, 10.3); disclaimers; accountant-friendly exports |
| Tax and VAT rule changes | Wrong estimates | Config-driven rules, yearly review each April, feature disables if config is missing |
| Infra or AI cost spikes | Margin erosion | Usage caps, cost dashboards, compression, feature flags |
| PWA limits on iPhone | Weaker notifications and background sync | Clear install guide, sync-on-open, Capacitor wrapper later |
| Solo-founder bandwidth | Slow support and delays | Self-serve help pages, in-app guidance, automated emails, narrow scope, no human-heavy features |
| Payment regulation | Compliance risk | Never hold funds; use Stripe; seek advice before adding money movement |
| Spam/abuse of public pages | Reputation damage | Rate limits, bot protection, moderation tools |

---

## 18. Glossary

- **CIS (Construction Industry Scheme):** UK scheme where contractors deduct tax from subcontractors' payments and pay it to HMRC.
- **MTD (Making Tax Digital):** HMRC programme requiring digital records and quarterly updates; for Income Tax it applies to sole traders and landlords above phased income thresholds.
- **Self Assessment:** The UK system for reporting income not taxed at source.
- **Class 4 NI:** National Insurance on self-employed profits above a threshold.
- **PWA (Progressive Web App):** A web app that can be installed on a phone and work offline.
- **RLS (Row-Level Security):** Database feature restricting which rows a user can access. On this project, the same guarantee is implemented in Laravel.
- **ICO:** Information Commissioner's Office, the UK data protection regulator.
- **DPA:** Data Processing Agreement, the contract between a controller and a processor.
- **PECR:** Privacy and Electronic Communications Regulations (marketing messages and cookies).
- **E.164:** International phone number format (for example +447700900123).
- **Verified job:** A review tied to a real, logged job through a single-use link.
- **Tax pot:** A running estimate of money the user should set aside for tax and National Insurance.

---

## Appendix A: Example trade presets (seed data, editable)

**Electrician:** Call-out / diagnostic visit; Socket installation (per socket); Consumer unit replacement; Electrical Installation Condition Report (EICR); Light fitting (per fitting); EV charger installation; Materials (itemised); Hourly labour.

**Plumber:** Call-out fee; Boiler service; Tap/valve replacement; Radiator replacement; Leak repair; Unblocking; Bathroom fit (labour); Materials (itemised); Hourly labour.

**Cleaner:** Regular clean (per hour); Deep clean; End-of-tenancy clean; Oven clean; Window clean; Supplies.

**General:** Labour (hourly/day rate); Materials; Waste disposal; Travel; Deposit; Balance due.

## Appendix B: Message template starters (editable)

- **Invoice sent:** "Hi {first_name}, thanks for choosing {trader_name}. Here's your invoice for £{amount}, due {due_date}: {link}. Bank details are on the page. Thank you!"
- **Friendly reminder:** "Hi {first_name}, a quick reminder that invoice {number} for £{amount} was due on {due_date}. You can view it here: {link}. Thanks!"
- **Firm reminder:** "Hi {first_name}, invoice {number} (£{amount}) is now {days_overdue} days overdue. Please arrange payment today or let me know if there's a problem: {link}."
- **Review request:** "Hi {first_name}, thanks for having me out. If you're happy with the work, would you leave a quick review? It takes a minute: {link}"
- **Service due:** "Hi {first_name}, it's coming up to a year since your {service}. Shall I book you in? Just reply here."

## Appendix C: Reference sources to verify before launch

- GOV.UK: Making Tax Digital for Income Tax (eligibility, dates, software).
- GOV.UK: invoice requirements, VAT thresholds, simplified expenses and mileage rates, CIS guidance.
- ICO: data protection fee, UK GDPR guidance for small businesses, PECR guidance.
- CMA and GOV.UK: guidance on fake and misleading online reviews (DMCC Act 2024).
- Stripe and the chosen host: current pricing and region availability.

*End of document. Update the version and date when requirements change.*
