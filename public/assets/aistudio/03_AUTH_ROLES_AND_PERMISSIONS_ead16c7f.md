# 03 — Authentication (Sanctum) & Authorization (Spatie)

## 1. Authentication Architecture (`laravel/sanctum`)
EduVerity uses **Laravel Sanctum** in dual mode:
1. **Web Portal (Blade + Alpine.js):** Standard session cookie authentication (`web` guard) + Sanctum stateful SPA/AJAX authentication (`EnsureFrontendRequestsAreStateful`) so Alpine.js components (Assessment Wizard, GeoTag Map Filters, Admin API Importer) call `/api/v1/...` seamlessly with CSRF protection.
2. **API Token Mode (Future Mobile / Field Auditor App):** Standard Sanctum Personal Access Tokens (`$user->createToken('mobile-app')->plainTextToken`) exposed under `/api/v1/auth/login` and `/api/v1/auth/register`.

### Post-Login Redirect Logic
- If `$user->hasRole('admin')` → redirect to `/admin/dashboard`
- If `$user->hasRole('student')` → redirect to `/student/dashboard`

---

## 2. Roles & Permissions Matrix (`spatie/laravel-permission`)

### Phase 1 Active Roles
1. **`admin`** — Full platform control (College CRUD, External API Sync/Import, Student management, Assessment analytics, System settings).
2. **`student`** — Manage own academic/location profile, take/resume Adaptive AI Assessments, view personalized college recommendations & GeoTag maps, bookmark/compare colleges.

### Reserved Future Roles (Seeded as inactive/ready or documented for Phase 2 & 3)
3. **`moderator`** *(Phase 2)* — Review and approve/reject student-submitted college reviews.
4. **`field_auditor`** *(Phase 3)* — Submit on-ground campus inspection logs, facility ratings, and verified photos.
5. **`employer`** *(Phase 3+)* — View opt-in verified talent pools and post graduate roles.

### Granular Permissions List (Seeded in `RolesAndPermissionsSeeder`)
```php
$permissions = [
    // College Management
    'colleges.view',
    'colleges.create',
    'colleges.edit',
    'colleges.delete',
    'colleges.import_external',

    // Student & User Management
    'users.view',
    'users.manage',

    // Assessments
    'assessments.take',
    'assessments.view_own',
    'assessments.view_all',

    // Future Phase 2 & 3 Permissions (Registered now for zero-refactor expansion)
    'reviews.submit',
    'reviews.moderate',
    'audits.submit',
    'audits.approve',
];
```

### Role-to-Permission Mapping (Phase 1)
- **`admin`**: All permissions (`Permission::all()`).
- **`student`**: `colleges.view`, `assessments.take`, `assessments.view_own`, `reviews.submit`.

---

## 3. Route Protection & Middleware
Register Spatie middleware aliases in `bootstrap/app.php` (Laravel 11+):
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->statefulApi();
    $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
    ]);
})
```
- All `/admin/*` routes must use `['auth', 'role:admin']`.
- All `/student/*` routes must use `['auth', 'role:student']`.
- Public landing page (`/`) and public college directory (`/colleges`, `/colleges/{slug}`) require **no authentication** (guest-accessible).

---

## 4. Default Seeders (`DatabaseSeeder`)
1. **`RolesAndPermissionsSeeder`**: Creates roles and permissions idempotently using `firstOrCreate`.
2. **`AdminUserSeeder`**:
   - Email: `admin@eduverity.in`
   - Password: `Password@123` (documented for dev; change in production)
   - Role: `admin`
3. **`DemoStudentSeeder`**:
   - Email: `student@eduverity.in`
   - Password: `Password@123`
   - Role: `student`, pre-populated `StudentProfile` (State: Karnataka, City: Bengaluru, Stream: Engineering, Budget: ₹1,00,000 – ₹3,50,000/yr).
4. **`SampleIndianCollegesSeeder`**: Seeds 15–20 realistic Indian colleges (IITs, NITs, IIITs, State & Private colleges across Karnataka, Maharashtra, Tamil Nadu, Delhi, Telangana) with accurate `latitude`/`longitude`, tuition ranges, streams, and programs so the GeoTag Map and AI Assessment work immediately out of the box even before running an external API import.
