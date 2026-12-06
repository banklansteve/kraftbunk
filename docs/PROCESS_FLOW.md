# Tradesman Reputation & Invoicing Platform
## Process Flow & Product Specification (v1 Background Doc)

> **Saved:** 6 December 2026. Living background for user journeys. Phase order and scope come from `docs/PROJECT_BRIEF.md`. Stack choices are in `docs/DECISIONS.md`.

### 1. Product Vision
A mobile-first Progressive Web App (PWA) that helps individual tradespeople and small firms:
- Look professional
- Get paid faster
- Capture verified proof of work
- Build a public reputation through job-tied reviews
- Keep basic tax/admin records with minimal effort

**Primary goals for the business:**
- Generate side income with very low overhead, risk and ongoing expenses
- Stay lightweight (PWA, not native apps initially)
- Focus on UK trades (VAT, CIS awareness)
- High activation and retention through an extremely tight “job → invoice → review” loop

**Success metrics to optimise for:**
- Time from sign-up to first completed invoice + review request < 10–15 minutes
- High % of paid jobs that generate a review request
- Clear free → paid conversion driven by natural usage limits

---

### 2. Target User
- Sole traders and very small firms (1–3 people)
- Trades: plumbing, heating, electrical, building, painting, gardening, etc.
- Mostly work on mobile, often with poor signal on site
- Currently use a mix of WhatsApp, paper, basic invoicing apps, and word-of-mouth
- Value speed, professionalism, and proof more than advanced accounting features

---

### 3. High-Level User Journey

1. **Onboarding** (≈ 5 minutes)
2. **Job Creation & Quoting**
3. **During the Job** (photos, notes, offline)
4. **Completion → Invoicing → Payment**
5. **Review Collection & Reputation**
6. **Ongoing Admin** (expenses, tax pot, reminders, exports)
7. **Account & Billing**

---

### 4. Detailed Process Flows

#### 4.1 Sign-up & Onboarding
**Goal:** Get the user to a usable state (price list + bank details) as fast as possible and show them the full value loop quickly.

Steps:
1. User opens web link on phone → prompted to “Add to Home Screen” (PWA install).
2. Sign up with email or Google.
3. Enter:
   - Business name
   - Primary trade
   - Phone + email
   - VAT-registered? (Yes/No)
   - Work under CIS? (Yes/No)
4. Add bank details (sort code + account number) – required for invoices.
5. Optionally upload logo.
6. System generates a default price list based on selected trade (editable).
7. **Critical activation step:** Immediately offer a guided “Create sample / demo job” so the user experiences Quote → Invoice → Review request flow in under 2–3 minutes.

**Improvements / Notes:**
- Make “Add to Home Screen” + short checklist the primary path.
- Pre-populate sensible defaults wherever possible.
- After onboarding, surface a clear “You’re ready – create your first real job” CTA.

#### 4.2 Before & During a Job
**Goal:** Capture customer, site, scope, and evidence with minimal friction, including offline.

Steps:
1. Tap **+ New Job**.
2. Add customer (name + mobile is minimum; email optional).
3. Add site address + short description of work.
4. Take **before** photos + notes (auto-timestamped and geo-tagged if possible).
5. Work offline if needed → data stored locally and synced when connection returns.
6. Optionally create and send a **Quote**:
   - Customer receives a simple mobile-friendly link.
   - Customer taps **Accept** → quote converts to confirmed job.
7. Optional: Mark job “In Progress” and share photo updates with customer via the same link.

**Key behaviours:**
- Offline-first for photos, notes and basic job data.
- One-tap sharing via WhatsApp / SMS / email.
- Ability to add deposit / stage payment request on the quote (e.g. 30% deposit) – high value for no-show protection.

#### 4.3 Finishing the Job & Getting Paid
**Goal:** Turn completed work into a professional invoice and get paid as quickly as possible.

Steps:
1. Take **after** photos.
2. Mark job **Completed**.
3. Tap **Create Invoice**:
   - Pulls customer, site, description and any line items already added.
   - User adds/edits prices and quantities.
4. Share invoice via WhatsApp, SMS or email.
5. Customer opens a single clean page containing:
   - Invoice details
   - Bank details (and optional QR for bank transfer)
   - Selected before/after photos the tradesperson chose to share
   - Clear payment instructions and terms (e.g. “Payment due within 7 days”)
6. Tradesperson marks invoice **Paid** once money arrives (manual for v1).
7. System can auto-generate a simple receipt PDF at the point of marking paid.
8. If payment is late:
   - App surfaces friendly / neutral / firm reminder options.
   - Reminders are sent from the tradesperson’s own phone/number (not from a central system) to keep trust high and compliance low.

**Improvements:**
- Default payment terms set once and applied to all invoices.
- Optional future “Pay now” button (Stripe etc.) – deliberately out of scope for early versions to keep risk and overhead low.

#### 4.4 Building Reputation (Core Differentiator)
**Goal:** Convert every paid job into a verified, public review with minimal effort.

Steps:
1. After invoice is marked Paid, app prompts: **Request a review?**
2. One tap generates a unique WhatsApp (or SMS) link tied to that specific job.
3. Customer opens link → leaves star rating + short comment (no account required).
4. Review appears on the tradesperson’s **public profile** with a **“Verified Job”** badge.
5. Tradesperson can reply once to the review.
6. Tradesperson **cannot** edit or delete reviews.
7. Tradesperson can share their public profile link or download a printable QR code (for van, business cards, invoices, etc.).

**Timing & conversion improvements:**
- Prefer sending the review request 1–2 days after payment rather than instantly.
- Allow one gentle follow-up nudge if no response.
- Let tradesperson choose which photos appear alongside the review.
- Show private stats: review response rate, average rating, number of verified reviews.

**Public Profile requirements:**
- Clean, shareable URL
- Prominent “Verified by X paid jobs” counter
- Before/after gallery (controlled by tradesperson)
- Easy QR download + “Share via WhatsApp” button
- Extremely fast loading on mobile

#### 4.5 Weekly & Quarterly Admin
**Goal:** Light-touch record keeping that reduces accountant friction and helps with tax awareness.

Features:
- Photograph material receipts → app proposes merchant, amount, category, date for confirmation.
- Log mileage.
- View expenses by simple categories (materials, tools, travel, etc.).
- Running **Tax Pot** estimate (clearly labelled as an estimate only, not advice).
- Prompt before each UK quarter-end to review records.
- One-tap export of spreadsheet (CSV) + PDF summary for accountant.
- Simple customer re-engagement: reminders for past jobs (e.g. yearly boiler service) with one-tap message templates.

#### 4.6 Account & Billing
**Free Plan:**
- Limited number of invoices / jobs per month (suggested starting point: 5–8)
- Basic functionality
- App branding visible on customer-facing pages

**Pro Plan (~£7–9 / month or discounted annual):**
- Unlimited jobs & invoices
- Payment reminders
- Tax tools & better exports
- No App branding
- Full review & profile features

**Account controls:**
- Full data export at any time
- Complete account deletion (GDPR-friendly)
- Clear, simple subscription management

---

### 5. Core Principles for Development

- **Mobile-first PWA** – “Add to Home Screen” experience is primary.
- **Offline-first** for job creation, photos, notes and basic data. Sync when online.
- **Extremely low friction** on the critical path: New Job → Complete → Invoice → Request Review.
- **Trust & transparency**: Reviews are permanent once submitted. Verified badge only appears on genuinely completed + paid jobs.
- **Low risk / low overhead**:
  - No holding of customer funds in early versions
  - No complex accounting or tax advice
  - Reminders sent from the user’s own device/number where possible
  - Minimal third-party dependencies
- **Data ownership**: User can export or delete everything easily.
- **UK-specific awareness**: VAT status, CIS, quarterly tax cycle.

---

### 6. Suggested MVP Scope (for first development pass)

Must-have:
- Full onboarding + demo job flow
- Job creation with before/after photos + notes (offline capable)
- Quote → Accept → Job
- Invoice generation + shareable customer page (with bank details + selected photos)
- Mark as Paid + review request flow
- Public profile with verified reviews + QR
- Basic free vs Pro limits
- Simple expense photo capture + tax pot estimate
- Data export

Nice-to-have (phase 2):
- Deposit / stage payments
- In-progress photo updates to customer
- Smarter review timing + second nudge
- Customer re-engagement reminders
- Mileage logging
- Advanced export options

Out of scope for early versions:
- Native iOS/Android apps
- Multi-user / team accounts
- Built-in payment collection (Stripe etc.)
- Advanced accounting or bookkeeping
- Marketplace or supplier integrations

> **Phase note:** Expense capture and the tax pot are listed here as must-have, and in the project brief as Phase 3. Follow the brief until the founder changes that. See `docs/DECISIONS.md`.

---

### 7. Key Risks & Mitigations
- Review authenticity → Strictly tie “Verified Job” badge to completed + paid jobs only.
- Payment disputes → Keep the platform as a facilitator of communication and records, not a payment intermediary.
- Data protection → Full export + deletion, clear privacy policy, minimal data retention.
- Support burden → Excellent in-app guidance, short videos, and a single support channel initially.

---

### 8. Technical Notes for Implementation
- Progressive Web App (installable, offline-capable)
- Local-first data with background sync
- Mobile-optimised customer-facing pages (invoice, quote, review, public profile)
- Simple, fast public profile (good for sharing and QR)
- Clean data model around: User / Business, Customer, Job, Quote, Invoice, Review, Expense, Photo
- Clear separation between private job data and public profile/review data
- Implementation stack is Laravel, Vue 3, Tailwind CSS, and Inertia.js (`docs/DECISIONS.md`)

This document should be treated as living background context. Prioritise making the core loop (Job → Invoice → Verified Review) as fast and reliable as possible.
