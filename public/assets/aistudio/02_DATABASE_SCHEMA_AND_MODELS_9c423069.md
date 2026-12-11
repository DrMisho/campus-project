# 02 — Database Schema & Eloquent Models

## 1. Entity Relationship Overview
- `users` (1) ── (1) `student_profiles`
- `users` (1) ── (N) `assessment_sessions`
- `assessment_sessions` (1) ── (N) `assessment_questions`
- `assessment_sessions` (1) ── (N) `assessment_recommendations` ── (1) `colleges`
- `colleges` (1) ── (N) `college_programs`
- `colleges` & `users` ── (MorphMany) `media` (via Spatie Media Library)
- `users` ── (MorphToMany) `roles` / `permissions` (via Spatie Permission)

---

## 2. Table Definitions (Migrations)

### A. `users` (Extend Laravel default)
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `name` | `string(255)` | Required |
| `email` | `string(255)` | Unique, indexed |
| `phone` | `string(20)` | Nullable |
| `password` | `string(255)` | Hashed |
| `is_active` | `boolean` | Default `true` |
| `access_tier` | `enum('free','premium')` | Default `'free'` *(Phase 2 payment gating hook)* |
| `email_verified_at` | `timestamp` | Nullable |
| `remember_token` | `string(100)` | Nullable |
| `timestamps` | `timestamps` | `created_at`, `updated_at` |

### B. `student_profiles`
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `user_id` | `foreignId` | Unique, references `users.id` onDelete cascade |
| `current_education_level` | `string(100)` | e.g., `12th Grade`, `Diploma`, `Undergraduate` |
| `academic_stream` | `string(100)` | e.g., `Engineering`, `Medical`, `Commerce`, `Arts`, `Management`, `Computer Applications` |
| `academic_percentage` | `decimal(5,2)` | Nullable (0.00–100.00) |
| `entrance_exams` | `json` | Nullable, e.g., `[{"name":"JEE Main","score":"92 percentile"}]` |
| `annual_budget_min_inr` | `integer unsigned` | Nullable (INR per year) |
| `annual_budget_max_inr` | `integer unsigned` | Nullable (INR per year) |
| `preferred_states` | `json` | Nullable, array of Indian state names |
| `home_city` | `string(120)` | Nullable |
| `home_state` | `string(120)` | Nullable |
| `home_latitude` | `decimal(10,7)` | Nullable (for GeoTag distance calculation) |
| `home_longitude` | `decimal(10,7)` | Nullable |
| `career_interests` | `json` | Nullable, array of tags *(Phase 3 Employer Matching readiness)* |
| `skill_tags` | `json` | Nullable, array of tags *(Phase 3 Employer Matching readiness)* |
| `expected_graduation_year` | `smallInteger unsigned` | Nullable *(Phase 3 Employer Matching readiness)* |
| `timestamps` | `timestamps` | |

### C. `colleges`
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `external_aicte_id` | `string(100)` | Nullable, **Unique**, indexed (from `anburocky3/indian-colleges-data`, e.g., `1-44641241273`) |
| `slug` | `string(255)` | Unique, indexed |
| `name` | `string(255)` | Required, indexed |
| `university_affiliation` | `string(255)` | Nullable (from external API `university` field) |
| `institution_type` | `string(100)` | e.g., `Government`, `Private`, `Autonomous`, `Affiliated`, `Deemed` |
| `state` | `string(120)` | Required, indexed |
| `district` | `string(120)` | Nullable, indexed |
| `city` | `string(120)` | Nullable |
| `address` | `text` | Nullable |
| `pincode` | `string(15)` | Nullable |
| `latitude` | `decimal(10,7)` | Nullable, indexed (for Leaflet GeoTag map) |
| `longitude` | `decimal(10,7)` | Nullable, indexed |
| `website_url` | `string(255)` | Nullable |
| `established_year` | `smallInteger unsigned` | Nullable |
| `annual_tuition_min_inr` | `integer unsigned` | Nullable |
| `annual_tuition_max_inr` | `integer unsigned` | Nullable |
| `hostel_fee_annual_inr` | `integer unsigned` | Nullable |
| `avg_placement_lpa` | `decimal(5,2)` | Nullable (Lakhs Per Annum) |
| `placement_rate_percent` | `decimal(5,2)` | Nullable |
| `streams` | `json` | Nullable, e.g., `["Engineering","Management","Pharmacy"]` |
| `description` | `text` | Nullable |
| `facilities_summary` | `json` | Nullable, e.g., `{"hostel":true,"labs":true,"library":true,"wifi":true}` |
| `is_verified` | `boolean` | Default `false` *(Phase 2/3 verification badge)* |
| `verification_status` | `enum('unverified','pending_audit','audited')` | Default `'unverified'` |
| `last_audited_at` | `timestamp` | Nullable *(Phase 3 field audit hook)* |
| `is_active` | `boolean` | Default `true`, indexed |
| `data_source` | `enum('manual','aicte_api')` | Default `'manual'` |
| `external_synced_at` | `timestamp` | Nullable |
| `raw_external_payload` | `json` | Nullable (stores original API snapshot for traceability) |
| `timestamps` | `timestamps` | |
| `softDeletes` | `timestamp` | `deleted_at` |

### D. `college_programs`
Stores courses/programmes offered by a college (imported from `GET /api/institutions/states/{state}/{aicteid}` or added manually by Admin).
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `college_id` | `foreignId` | References `colleges.id` onDelete cascade |
| `name` | `string(255)` | e.g., `Computer Science and Engineering` |
| `level` | `string(100)` | e.g., `UNDER GRADUATE`, `POST GRADUATE`, `DIPLOMA` |
| `stream` | `string(100)` | Nullable, e.g., `Engineering and Technology`, `Management` |
| `intake_capacity` | `integer unsigned` | Nullable |
| `annual_fee_inr` | `integer unsigned` | Nullable |
| `duration_years` | `decimal(3,1)` | Nullable |
| `timestamps` | `timestamps` | |

### E. `assessment_sessions`
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `uuid` | `uuid` | Unique, indexed (used in public-safe URLs/API) |
| `user_id` | `foreignId` | References `users.id` onDelete cascade |
| `status` | `enum('in_progress','completed','abandoned')` | Default `'in_progress'` |
| `target_questions_count` | `tinyInteger unsigned` | Default `9` (configurable 8–10) |
| `current_step` | `tinyInteger unsigned` | Default `1` |
| `ai_provider_used` | `string(50)` | e.g., `openai` |
| `ai_model_used` | `string(100)` | e.g., `gpt-4o-mini` |
| `student_context_snapshot` | `json` | Snapshot of `student_profiles` at session start |
| `ai_diagnostic_summary` | `json` | Nullable — populated upon completion (strengths, learning style, ideal campus environment, recommended streams, career paths, risk flags) |
| `completed_at` | `timestamp` | Nullable |
| `timestamps` | `timestamps` | |

### F. `assessment_questions`
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `assessment_session_id` | `foreignId` | References `assessment_sessions.id` onDelete cascade |
| `step_number` | `tinyInteger unsigned` | 1 to 10 |
| `category` | `string(80)` | e.g., `academic_aptitude`, `budget_priority`, `campus_culture`, `location_mobility`, `career_goal`, `learning_style` |
| `question_text` | `text` | Generated by AI |
| `question_type` | `enum('single_choice','multi_choice','scale','short_text')` | Default `'single_choice'` |
| `options` | `json` | Nullable, array of `{ "id": "A", "label": "...", "signal": "..." }` |
| `ai_rationale` | `text` | Nullable — internal reason why AI asked this adaptive question |
| `student_answer` | `json` | Nullable — stores selected option(s) or text |
| `answered_at` | `timestamp` | Nullable |
| `timestamps` | `timestamps` | |

### G. `assessment_recommendations`
| Column | Type | Constraints / Notes |
| :--- | :--- | :--- |
| `id` | `bigint unsigned` | PK, AI |
| `assessment_session_id` | `foreignId` | References `assessment_sessions.id` onDelete cascade |
| `college_id` | `foreignId` | References `colleges.id` onDelete cascade |
| `rank_position` | `tinyInteger unsigned` | 1, 2, 3... |
| `overall_match_score` | `decimal(5,2)` | 0.00 to 100.00 |
| `score_breakdown` | `json` | `{"budget_fit":95,"location_fit":88,"stream_fit":92,"ai_personality_fit":90}` |
| `distance_km` | `decimal(8,2)` | Nullable (calculated via Haversine formula from student home coords) |
| `ai_match_explanation` | `text` | Personalized, unbiased explanation of why this college fits (and potential trade-offs) |
| `timestamps` | `timestamps` | |

---

## 3. Spatie Media Library Collections

### On `College` Model (`implements HasMedia` + `use InteractsWithMedia`)
- **`logo`**: Single file (`->singleFile()`), accepts `image/jpeg`, `image/png`, `image/webp`. Generates `thumb` (200x200) conversion.
- **`campus_gallery`**: Multiple files, accepts `image/jpeg`, `image/png`, `image/webp` (max 5MB each). Generates `card` (800x500) and `thumb` (300x200) conversions.
- **`audit_photos`**: Reserved for Phase 3 Field Auditors.

### On `User` Model (`implements HasMedia` + `use InteractsWithMedia`)
- **`avatar`**: Single file (`->singleFile()`), accepts `image/jpeg`, `image/png`, `image/webp`. Generates `thumb` (150x150).
