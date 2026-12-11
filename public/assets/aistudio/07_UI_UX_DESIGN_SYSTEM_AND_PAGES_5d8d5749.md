# 07 — UI/UX Design System & Page Specifications

## 1. Visual Identity & Brand Palette (`EduVerity`)
The UI must look executive, trustworthy, modern, and distinctly **anti-spam / student-first** (inspired by Linear, Stripe, and modern EdTech platforms—clean whitespace, crisp typography, subtle elevation, zero cluttered banner ads).

### Tailwind Color Tokens
- **Primary (Deep Navy):** `#0F294A` (`navy-900`) / `#1E3A5F` (`navy-800`) — Headers, primary buttons, sidebar navigation, trust authority.
- **Accent (Verity Teal):** `#0D9488` (`teal-600`) / `#14B8A6` (`teal-500`) — Verification badges, progress bars, AI highlights, active states, CTAs.
- **Surface / Canvas:** `#F8FAFC` (`slate-50`) page background, `#FFFFFF` cards with subtle `border-slate-200/80` and `shadow-sm`.
- **Typography:** `Plus Jakarta Sans` (headings) + `Inter` (body & data tables) loaded via Google Fonts.
- **Status Badges:**
  - Verified / Audited: `bg-emerald-50 text-emerald-700 border-emerald-200`
  - AI Match Score (>85%): `bg-teal-50 text-teal-700 border-teal-200`
  - Unverified / Pending: `bg-amber-50 text-amber-700 border-amber-200`

---

## 2. Landing Page (`/`) — High-Conversion Layout
Design an ultra-polished, responsive landing page with the following sections:
1. **Sticky Glassmorphic Navbar:**
   - EduVerity Logo (shield + graduation cap + checkmark SVG icon + `EduVerity` two-tone Navy/Teal wordmark).
   - Links: *How It Works*, *Explore Colleges*, *Why Unbiased?*, *For Students*.
   - Actions: `Log In` (ghost button) + `Start Free AI Assessment` (Teal primary button).
2. **Hero Section (Split Layout with Subtle Gradient Mesh):**
   - Trust Pill: `100% Commission-Free • Zero Paid Rankings • Built for India`
   - Headline: **"Find Your True-Fit Indian College—Guided by AI, Never by Commissions."**
   - Subheadline: Explain adaptive AI diagnostics, verified fee reality, and interactive GeoTag campus mapping.
   - Dual CTAs: `Take the 3-Minute AI Assessment` + `Browse Verified Directory`.
   - Right-side Visual Card: Interactive-looking preview mockup showing a sample **94% Match Card** (Budget Fit, Distance km, Verified Badge) floating cleanly over a stylized India map backdrop.
3. **The Problem vs. EduVerity Comparison Table:**
   - Clean 2-column side-by-side comparison card contrasting **Traditional Lead-Gen Portals** (red X icons: paid rankings, spam calls, fake reviews) vs. **EduVerity** (teal check icons: student-first, adaptive AI, transparent fees, GeoTag truth).
4. **How It Works (5-Step Horizontal Visual Flow):**
   - 1. Profile → 2. Adaptive AI Test → 3. Smart Matching → 4. Interactive GeoTag Map → 5. Honest Decision.
5. **Featured Colleges Preview:**
   - Grid of 3–6 sample colleges pulled dynamically from the database (with Logo, State, Tuition Range, Streams, and "View Details" link).
6. **Future Vision Banner (Subtle Trust Builder):**
   - Brief highlight of the upcoming Human-Verified Reviews, On-Ground Field Audits, and Employer Career Pathways.
7. **Clean Footer:** Brand summary, quick links, and copyright (`© 2026 EduVerity`).

---

## 3. Public College Directory (`/colleges`) & Detail Page (`/colleges/{slug}`)
- **Directory Page:**
  - Top filter bar: Search input, State dropdown, Stream dropdown, Institution Type, Max Annual Budget slider/input, and a **Grid View / Interactive Map View toggle**.
  - Map View renders all filtered colleges on a full-width **Leaflet.js OpenStreetMap** canvas with custom teal markers and clickable popups linking to the college detail page.
- **College Detail Page:**
  - Hero header with college logo (Spatie Media), name, university affiliation, location, institution type pill, and verification badge.
  - Key Metrics Strip: Annual Tuition Range (INR), Hostel Fee, Avg Placement (LPA), Placement Rate (%).
  - Campus Gallery lightbox (Spatie Media `campus_gallery`).
  - Offered Programs table (`college_programs`).
  - Interactive Leaflet GeoTag Map centered on the campus coordinates.
  - Prominent CTA Card: *"Is this college right for your budget & goals? Take the Adaptive AI Assessment."*

---

## 4. Student Dashboard & Adaptive AI Assessment Wizard

### Student Dashboard (`/student/dashboard`)
- Clean sidebar + topbar layout (`Dashboard`, `My Profile`, `AI Assessments`, `Explore Colleges`).
- **Profile Readiness Banner:** Shows completion percentage (e.g., 80%) and prompts to set home city/budget if missing.
- **Hero Action Card:** "Start New Adaptive AI Assessment" (or "Resume Assessment — Step 4 of 9").
- **Recent Assessment History Table/Cards:** Date, Student Archetype, Top Recommended College, Match Score, and `View Full Report` button.

### Step-by-Step AI Assessment Wizard (`/student/assessments/{uuid}`)
- Distraction-free centered card (`max-w-2xl mx-auto`) with top slim navbar (`Exit & Save Progress`).
- **Animated Progress Bar:** Smooth Teal fill (`Step 3 of 9`) + Category Pill.
- **Question Display:** Large, legible typography (`text-xl font-semibold text-navy-900`).
- **Interactive Answer Cards:** Large clickable option cards (radio/checkbox style) with keyboard accessibility, hover border highlight, and selected Teal ring.
- **Smart Loading State:** When clicking `Next Question`, display a refined pulse/spinner state (*"Analyzing your answer & crafting the next question..."*) while Alpine.js awaits `/api/v1/assessments/{uuid}/answer`.

### Results & GeoTag Recommendations Page (`/student/assessments/{uuid}/results`)
- **AI Diagnostic Profile Header:** Student Archetype badge, Executive Summary, Strengths tags, Recommended Streams, Career Pathways, and **"Watch-Out Flags"** (amber alert card highlighting fee/placement traps to avoid).
- **Split-Screen / Tabbed Recommendations + Interactive GeoTag Map:**
  - Left/Top: Ranked College Match Cards (`#1` to `#10`) showing circular/bar **Overall Match Score (e.g., 93%)**, mini score breakdown bars (Budget, Stream, Location, AI Fit), Distance in km from student's home city, Annual Fee range, and the personalized **AI Unbiased Explanation**.
  - Right/Bottom: Sticky **Leaflet.js Map** plotting the student's home pin (Navy) and all recommended colleges (Teal numbered pins `#1–#10`). Clicking a card pans/zooms the map to that college and opens its popup.

---

## 5. Admin Dashboard (`/admin/dashboard` & Sub-pages)
- Modern dark-navy sidebar (`#0F294A`) with crisp white/slate content canvas.
- **Sidebar Navigation:**
  - `Dashboard Overview`
  - `Colleges Directory (CRUD)`
  - `Import from AICTE API` *(highlighted utility)*
  - `Students`
  - `AI Assessments`
  - `View Public Site ↗`
- **Dashboard KPI Cards (4-column grid):**
  - Total Colleges (with breakdown: AICTE Imported vs. Manual)
  - GeoTagged Colleges Count (% mapped on Leaflet)
  - Registered Students
  - Completed AI Assessments
- **Recent Activity Panels:** Latest registered students + latest completed AI assessments.
- **College Import Page (`/admin/colleges-import`):** Clean two-tab interface (Search & Selective Import + Bulk State Chunked Import) with live Alpine.js progress bar and status badges.
