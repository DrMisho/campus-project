# 08 — Future Phases Readiness (Phase 2 & Phase 3 Architectural Guardrails)

Phase 1 delivers the complete MVP, Adaptive AI Assessment, External AICTE API Importer, Local CRUD, and GeoTag Mapping. To ensure **Phase 2** and **Phase 3** plug in seamlessly with **zero breaking schema or auth refactors**, the Phase 1 codebase MUST maintain the following hooks:

---

## 1. Phase 2 Readiness (Verification, Reviews & Monetization)
- **Roles & Permissions:** `moderator` role and `reviews.submit` / `reviews.moderate` permissions are already seeded via `spatie/laravel-permission`.
- **Student Tier Gating:** `users.access_tier` (`free` | `premium`) is already present on the `users` table. In Phase 2, integrating **Razorpay / Cashfree (UPI, Cards, Net Banking)** simply adds a `payments` table and flips `access_tier = 'premium'` upon verified webhook/callback.
- **College Verification Flag:** `colleges.is_verified` and `colleges.verification_status` (`unverified`, `pending_audit`, `audited`) are already in place so Phase 2 human-moderated reviews and verified fee breakdowns attach directly via `college_id`.

---

## 2. Phase 3 Readiness (Field Auditors, Employer Loop & Regional Languages)
- **Field Auditor Portal:**
  - `laravel/sanctum` API token authentication is already configured under `/api/v1/auth/*` so a dedicated mobile-friendly Field Auditor portal/app can authenticate immediately using the `field_auditor` role.
  - `colleges.last_audited_at` and the `audit_photos` Spatie Media Library collection are pre-defined to support versioned campus audit logs (e.g., *"Labs Upgraded Q3 2026"*).
- **Future Employer Connectivity (Education-to-Employment Loop):**
  - `student_profiles` already stores structured `career_interests` (JSON), `skill_tags` (JSON), and `expected_graduation_year`.
  - `assessment_sessions.ai_diagnostic_summary` already extracts structured `career_pathways` and `key_strengths`.
  - In Phase 3+, adding an `employers` module and `employer` Spatie role allows matching verified students and college placement outcomes directly to hiring companies without altering student onboarding tables.
- **Multi-Language Localization:**
  - Keep UI labels clean and avoid hardcoding text inside complex PHP logic so Laravel's `__()` translation helper can easily support Hindi, Tamil, Telugu, Kannada, and Marathi in Phase 3.
