# 04 — External Indian Colleges API Integration & Admin CRUD

## 1. External Data Source: `anburocky3/indian-colleges-data`
- **Repository:** `https://github.com/anburocky3/indian-colleges-data`
- **Live API Base URL:** `https://indian-colleges-list.vercel.app/api`
- **Dataset Scope:** 39,268+ Indian institutions sourced from AICTE (private, government, autonomous, and affiliated colleges across all Indian states and union territories).

### Verified Upstream Endpoints to Integrate
| Purpose | Method & Endpoint | Notes |
| :--- | :--- | :--- |
| **List Available States** | `GET /institutions/states` | Returns `{ states: [{ name, slug }] }`. Cache locally for 24 hours. |
| **Search Institutions (Preferred for UI)** | `GET /institutions/search?state={state}&q={query}&page=1&limit=20` | Requires BOTH `state` and `q` (min 3 chars). Returns `{ total, page, limit, results: [{ id, name, university, state, district, programmes_count }] }`. |
| **Get Institutions by State** | `GET /institutions/states/{state}` | Returns state-level snapshot array. Much lighter than the 11.9MB full dump; ideal for shared hosting batch imports. |
| **Get Institution Details + Courses** | `GET /institutions/states/{state}/{aicteid}` | Returns full institution metadata + programmes/courses list. |
| **Full Snapshot (CLI / Background Only)** | `GET /institutions` | ~11.9MB JSON. **Never** call this synchronously in a web request; use only via Artisan CLI if ever needed. |

---

## 2. `IndianCollegesApiService` (`app/Services/Colleges/IndianCollegesApiService.php`)
Implement a clean, resilient HTTP client using Laravel's `Http::baseUrl(config('services.indian_colleges.base_url'))`:
- `getStates(): array` — Cached for 24 hours (`Cache::remember('indian_colleges_states', 86400, ...)`).
- `search(string $state, string $query, int $page = 1, int $limit = 20): array` — Validates `strlen(trim($query)) >= 3`, returns normalized pagination structure.
- `getByState(string $state): array` — Fetches all colleges for a selected state with 45s timeout and graceful error handling.
- `getInstitutionDetails(string $state, string $aicteId): ?array` — Fetches detailed course/programme data for a single college.
- **Resilience:** Wrap all calls in `try/catch` with `->retry(2, 500)`. If the upstream API returns 5xx or times out, throw a clean `ExternalApiException` that displays a user-friendly alert in the Admin UI without crashing the page.

---

## 3. `CollegeImportService` (`app/Services/Colleges/CollegeImportService.php`)
Responsible for safely mapping and upserting external API records into the local `colleges` and `college_programs` tables.

### Field Mapping Rules
- `external_aicte_id` ← upstream `id` / `aicte_id` (Unique key for idempotent `updateOrCreate`)
- `name` ← upstream `name` / `institution_name`
- `slug` ← `Str::slug($name . '-' . $district)` (ensure uniqueness)
- `university_affiliation` ← upstream `university`
- `state` ← upstream `state`
- `district` ← upstream `district`
- `address` ← upstream `address` (if present)
- `institution_type` ← normalized from upstream `institution_type` / `type` (fallback `'Affiliated'`)
- `data_source` ← `'aicte_api'`
- `external_synced_at` ← `now()`
- `raw_external_payload` ← full upstream JSON object

### Critical Data Preservation Rule (Merge, Don't Clobber!)
When re-importing or syncing an existing college (matched by `external_aicte_id`):
- **DO update:** `university_affiliation`, `district`, `external_synced_at`, `raw_external_payload`, and newly discovered `college_programs`.
- **DO NOT overwrite** locally enriched fields if they are already populated by an Admin: `annual_tuition_min_inr`, `annual_tuition_max_inr`, `avg_placement_lpa`, `latitude`, `longitude`, `description`, `is_verified`, or uploaded Spatie Media images.

### Shared Hosting Safety (Chunked Batch Import)
- When an Admin clicks **"Import State"** (e.g., 500–2,000 colleges in a state), process records in chunks of **100** using `DB::transaction()` or paginated AJAX batch calls (e.g., 100 records per request with a live progress bar in Alpine.js) so PHP never hits Hostinger's `max_execution_time` or memory limits.

---

## 4. Admin External API Browser & Importer UI (`/admin/colleges/import`)
Build a dedicated, sleek Admin page with two tabs:
1. **Tab 1: Search & Selective Import**
   - Dropdown: Select Indian State (populated from `GET /institutions/states`).
   - Search input: College name / keyword (min 3 chars).
   - Results table showing: College Name, University Affiliation, District, Programmes Count, and **Import Status Badge** (`Already in DB` vs `Not Imported`).
   - Checkbox selection + **"Import Selected Colleges"** button (fetches full details + courses for each selected college and imports them).
2. **Tab 2: Bulk State Import**
   - Select State → Preview total records count → Click **"Start Chunked Import"** with an Alpine.js live progress bar (`Imported 200 / 850 colleges...`).
   - Option checkbox: *"Skip already imported colleges"* (checked by default).

### Artisan CLI Command
`php artisan colleges:sync-state "Karnataka" --limit=200`
Allows the developer/admin to seed or update states directly from the terminal with a Symfony progress bar.

---

## 5. Local Admin CRUD for Colleges (`/admin/colleges`)
Full Create, Read, Update, Delete management for all colleges (both `manual` and `aicte_api` records):
- **Index (`/admin/colleges`):**
  - Search by name/university/city, filter by State, Institution Type, Data Source (`manual` / `aicte_api`), Verification Status, and Active status.
  - Paginated table (20 per page) with Logo thumbnail, Name, State/District, Fee Range (INR), Placement Avg (LPA), Coordinates status badge (`Mapped` / `Needs GeoTag`), Verified toggle, and Edit/Delete actions.
- **Create & Edit (`/admin/colleges/create`, `/admin/colleges/{college}/edit`):**
  - **Basic Info:** Name, University Affiliation, Type, Established Year, Website URL, Streams (multi-select tags), Active/Verified toggles.
  - **Location & Interactive GeoTag Picker:** State, District, City, Address, Pincode + an embedded **Leaflet.js interactive map** where clicking or dragging a pin automatically fills `latitude` and `longitude` (plus a "Geocode from City/Address" helper button using free Nominatim OpenStreetMap search).
  - **Financials & Outcomes:** Annual Tuition Min/Max (INR), Annual Hostel Fee (INR), Average Placement (LPA), Placement Rate (%).
  - **Media Uploads (Spatie Media Library):**
    - Single College Logo uploader with live preview.
    - Multi-image Campus Gallery uploader with ability to delete individual gallery photos.
  - **Programs / Courses Sub-Manager:** Inline dynamic Alpine.js repeater to add/edit/remove `college_programs` (Course Name, Level, Stream, Intake, Annual Fee).
- **Delete:** Soft delete (`deleted_at`) with confirmation modal.
