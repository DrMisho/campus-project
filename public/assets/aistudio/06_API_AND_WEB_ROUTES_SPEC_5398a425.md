# 06 — Web & Sanctum API Routes Specification

## 1. Public Web Routes (`routes/web.php`)
| Method | URI | Controller & Action | Middleware | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `LandingController@index` | `guest` / `web` | High-converting EduVerity landing page |
| `GET` | `/colleges` | `PublicCollegeController@index` | `web` | Public searchable & filterable college directory + Leaflet map view |
| `GET` | `/colleges/{college:slug}` | `PublicCollegeController@show` | `web` | Public college detail page (programs, fees, GeoTag map, gallery) |

---

## 2. Authentication Routes (`routes/web.php`)
| Method | URI | Controller & Action | Middleware |
| :--- | :--- | :--- | :--- |
| `GET/POST` | `/login` | `AuthenticatedSessionController` | `guest` |
| `GET/POST` | `/register` | `RegisteredUserController` (auto-assigns `student` role) | `guest` |
| `POST` | `/logout` | `AuthenticatedSessionController@destroy` | `auth` |

---

## 3. Student Portal Routes (`routes/web.php` — Middleware: `['auth', 'role:student']`)
| Method | URI | Controller & Action | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/student/dashboard` | `StudentDashboardController@index` | Overview, profile completion meter, past/in-progress assessments, top matches |
| `GET` | `/student/profile` | `StudentProfileController@edit` | Academic background, budget (INR), preferred states, home location pin-picker |
| `PUT` | `/student/profile` | `StudentProfileController@update` | Saves `StudentProfile` + optional Avatar via Spatie Media Library |
| `GET` | `/student/assessments/start` | `AssessmentController@start` | Starts a new `AssessmentSession` (or resumes existing `in_progress`) |
| `GET` | `/student/assessments/{session:uuid}` | `AssessmentController@wizard` | Interactive Step-by-Step AI Assessment Wizard (Alpine.js + Sanctum API) |
| `GET` | `/student/assessments/{session:uuid}/results` | `AssessmentController@results` | AI Diagnostic Report + Ranked College Cards + Interactive GeoTag Map |

---

## 4. Admin Dashboard Routes (`routes/web.php` — Middleware: `['auth', 'role:admin']`)
| Method | URI | Controller & Action | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `AdminDashboardController@index` | KPI cards (Colleges, Imported vs Manual, Students, Completed Assessments, Top States) |
| `RESOURCE` | `/admin/colleges` | `CollegeController` | Full CRUD (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) |
| `DELETE` | `/admin/colleges/{college}/media/{media}` | `CollegeController@destroyMedia` | Delete individual Spatie Media gallery image |
| `GET` | `/admin/colleges-import` | `CollegeImportController@index` | External API (`anburocky3/indian-colleges-data`) browser & bulk importer UI |
| `GET` | `/admin/colleges-import/search` | `CollegeImportController@search` | Proxies search to `IndianCollegesApiService` + flags already-imported IDs |
| `POST` | `/admin/colleges-import/selected` | `CollegeImportController@importSelected` | Imports selected AICTE colleges + fetches their courses |
| `POST` | `/admin/colleges-import/state-chunk` | `CollegeImportController@importStateChunk` | Chunked state import endpoint for Alpine.js progress bar |
| `GET` | `/admin/students` | `StudentManagementController@index` | Paginated list of registered students, profiles, and assessment counts |
| `GET` | `/admin/students/{user}` | `StudentManagementController@show` | View student profile & assessment history |
| `PATCH` | `/admin/students/{user}/toggle-status` | `StudentManagementController@toggleStatus` | Activate/deactivate student account |
| `GET` | `/admin/assessments` | `AssessmentAnalyticsController@index` | List of all AI assessment sessions, completion rates, and diagnostic summaries |

---

## 5. Sanctum API Routes (`routes/api.php` — Prefix: `/api/v1`)

### Public / Auth Token Endpoints
| Method | URI | Middleware | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/v1/auth/register` | `throttle:10,1` | Register student & return Sanctum token |
| `POST` | `/api/v1/auth/login` | `throttle:10,1` | Issue Sanctum token |
| `POST` | `/api/v1/auth/logout` | `auth:sanctum` | Revoke current token |
| `GET` | `/api/v1/colleges` | Public | Filterable JSON list of active colleges (supports `state`, `stream`, `max_budget`, `q`, `lat`, `lng`) |
| `GET` | `/api/v1/colleges/{college:slug}` | Public | Single college JSON with programs & media URLs |

### Authenticated Student Assessment API (`auth:sanctum`, `role:student`)
| Method | URI | Description |
| :--- | :--- | :--- |
| `POST` | `/api/v1/assessments` | Creates new `AssessmentSession` & generates Question #1 |
| `GET` | `/api/v1/assessments/{session:uuid}` | Returns session state, progress %, current unanswered question, and answered history |
| `POST` | `/api/v1/assessments/{session:uuid}/answer` | Submits answer for current step → generates next adaptive question OR triggers final diagnostic & college matching if `current_step == target_questions_count` |
| `GET` | `/api/v1/assessments/{session:uuid}/results` | Returns `ai_diagnostic_summary` + ranked `recommendations` with GeoJSON coordinates for Leaflet |

### Standard JSON Response Envelope
```json
{
  "success": true,
  "message": "Next adaptive question generated.",
  "data": { }
}
```
