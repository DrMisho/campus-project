# EduVerity — Master Specification & Build Guide for Google AI Studio

## 1. Project Overview
**EduVerity** is an unbiased, student-first, AI-powered college discovery and guidance platform built for the Indian higher education market. Unlike commission-based lead-generation portals (which sell student phone numbers and rank paying colleges higher), EduVerity aligns 100% with student outcomes through:
1. **Adaptive AI Assessment Engine:** A step-by-step (8–10 questions) diagnostic wizard powered by **OpenAI API (ChatGPT)** (with an abstracted provider layer also compatible with Gemini API) that dynamically adapts each question based on previous answers.
2. **Multi-Variable College Matching & GeoTagging:** Algorithmic filtering combining budget, state/location, academic stream, AI diagnostic profile, and interactive **OpenStreetMap / Leaflet** campus mapping with distance metrics.
3. **Hybrid Indian College Data Engine:** Live integration with the **`anburocky3/indian-colleges-data`** API (`https://indian-colleges-list.vercel.app`, 39,268+ AICTE colleges) combined with full local **Admin CRUD**, media uploads (**Spatie Media Library**), and data enrichment.

---

## 2. How to Use This Specification Folder (Instructions for AI Builder)
Read and implement the files in strict numerical order. Do not skip schema definitions, middleware rules, or JSON contracts.

| Order | File Name | Purpose |
| :--- | :--- | :--- |
| 01 | `01_SYSTEM_ARCHITECTURE_AND_STACK.md` | Tech stack, Composer/NPM packages, directory structure, `.env`, and Shared Hosting compatibility |
| 02 | `02_DATABASE_SCHEMA_AND_MODELS.md` | Full SQL/Migration schema, Eloquent models, casts, relationships, and Spatie Media collections |
| 03 | `03_AUTH_ROLES_AND_PERMISSIONS.md` | Laravel Sanctum dual-mode auth + Spatie Roles & Permissions (`admin`, `student` + future roles) |
| 04 | `04_EXTERNAL_COLLEGES_API_AND_ADMIN_CRUD.md` | `anburocky3/indian-colleges-data` API client, state/search importer, duplicate prevention, and local CRUD |
| 05 | `05_ADAPTIVE_AI_ASSESSMENT_ENGINE.md` | Step-by-step 8–10 question state machine, strict OpenAI JSON schemas, prompts, and matching algorithm |
| 06 | `06_API_AND_WEB_ROUTES_SPEC.md` | Complete Web & Sanctum API routes, controllers, Form Requests, and response contracts |
| 07 | `07_UI_UX_DESIGN_SYSTEM_AND_PAGES.md` | Brand palette (`EduVerity`), Tailwind CSS design system, Landing Page, Student & Admin Dashboards |
| 08 | `08_FUTURE_PHASES_READINESS.md` | Phase 2 (Reviews, Moderation, Razorpay UPI) & Phase 3 (Field Auditors, Employer Loop, Localization) hooks |

---

## 3. Core Technology Stack (Mandatory)
- **Framework:** Laravel 11+ (PHP 8.2+)
- **Database:** MySQL 8.0+ (with SQLite support for local development)
- **Authentication:** `laravel/sanctum` (Session-based for Blade web views + Bearer tokens for API & future mobile apps)
- **Authorization:** `spatie/laravel-permission`
- **File Uploads & Media:** `spatie/laravel-medialibrary`
- **Frontend:** Laravel Blade + Tailwind CSS (v3/v4 via Vite) + Alpine.js
- **Maps & GeoTagging:** Leaflet.js + OpenStreetMap tiles (100% free, no billing required)
- **AI Provider:** OpenAI API (`gpt-4o-mini` default, configurable via `.env`) behind `App\Contracts\AiProviderInterface`

---

## 4. Non-Negotiable Engineering Constraints
1. **Shared Hosting Ready (Hostinger):** Must run cleanly on standard shared hosting (Apache/LiteSpeed + PHP + MySQL). Do NOT require Docker, Redis, Supervisor, or WebSockets to function. Use `CACHE_STORE=database` or `file`, and `QUEUE_CONNECTION=sync` (or `database` with cron fallback).
2. **Clean Separation of Concerns:** Keep Controllers thin. Place business logic in `app/Services/` (`AiAssessmentService`, `CollegeMatchingService`, `IndianCollegesApiService`, `CollegeImportService`).
3. **Strict JSON Reliability:** All OpenAI API calls for question generation and final recommendations MUST use Structured JSON Outputs (`response_format: json_schema` or validated `json_object`) with graceful retry/fallback handling.
4. **No Placeholder UI:** Every Blade view (Landing Page, Public Directory, Student Dashboard, Assessment Wizard, Results + Map, Admin Dashboard) must be fully styled with Tailwind CSS, responsive across mobile/tablet/desktop, and visually polished.
5. **Security:** Validate all inputs via Laravel Form Requests, authorize all admin/student actions via Spatie permissions/middleware, sanitize outputs, and never expose API keys to the frontend.
