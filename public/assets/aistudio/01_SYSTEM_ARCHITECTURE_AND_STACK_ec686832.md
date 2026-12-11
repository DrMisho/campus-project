# 01 — System Architecture & Technology Stack

## 1. Environment & Package Requirements

### Composer Packages (`composer.json`)
```bash
composer require laravel/sanctum
composer require spatie/laravel-permission
composer require spatie/laravel-medialibrary
composer require openai-php/laravel
```
*(Alternatively, `Illuminate\Support\Facades\Http` may be used directly for OpenAI REST calls to minimize dependency conflicts and keep full control over `response_format` JSON schemas.)*

### NPM Packages (`package.json`)
```bash
npm install -D tailwindcss postcss autoprefixer @tailwindcss/forms @tailwindcss/typography
npm install alpinejs leaflet lucide
```
*(Leaflet CSS and JS can be bundled via Vite or loaded cleanly via CDN with integrity hashes; Tailwind CSS must be compiled via Vite for production).*

---

## 2. Environment Variables (`.env.example`)
```env
APP_NAME="EduVerity"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eduverity
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Sanctum Configuration
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:8000,127.0.0.1,127.0.0.1:8000

# AI Provider Abstraction (openai | gemini)
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-key-here
OPENAI_MODEL=gpt-4o-mini
OPENAI_TIMEOUT=30

# Optional Fallback / Alternative Provider
GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash

# External Indian Colleges API (anburocky3/indian-colleges-data)
INDIAN_COLLEGES_API_BASE_URL=https://indian-colleges-list.vercel.app/api
INDIAN_COLLEGES_API_TIMEOUT=45

# Spatie Media Library
MEDIA_DISK=public
```

---

## 3. Application Directory Structure
```text
app/
├── Console/
│   └── Commands/
│       └── SyncIndianCollegesCommand.php       # php artisan colleges:sync-state "{state}"
├── Contracts/
│   └── AiProviderInterface.php                 # Provider-agnostic AI contract
├── Http/
│   ├── Controllers/
│   │   ├── Public/
│   │   │   ├── LandingController.php
│   │   │   └── PublicCollegeController.php
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php
│   │   │   └── RegisteredUserController.php
│   │   ├── Student/
│   │   │   ├── StudentDashboardController.php
│   │   │   ├── StudentProfileController.php
│   │   │   └── AssessmentController.php
│   │   ├── Admin/
│   │   │   ├── AdminDashboardController.php
│   │   │   ├── CollegeController.php
│   │   │   ├── CollegeImportController.php     # External API Browser & Importer
│   │   │   ├── StudentManagementController.php
│   │   │   └── AssessmentAnalyticsController.php
│   │   └── Api/
│   │       ├── V1/
│   │       │   ├── AuthApiController.php       # Sanctum token endpoints
│   │       │   ├── AssessmentApiController.php # Step-by-step AJAX/API endpoints
│   │       │   └── CollegeApiController.php    # Public/Authenticated search & GeoTag API
│   ├── Middleware/
│   └── Requests/
│       ├── Admin/
│       │   ├── StoreCollegeRequest.php
│       │   ├── UpdateCollegeRequest.php
│       │   └── ImportCollegesRequest.php
│       └── Student/
│           ├── UpdateStudentProfileRequest.php
│           └── SubmitAssessmentAnswerRequest.php
├── Models/
│   ├── User.php
│   ├── StudentProfile.php
│   ├── College.php
│   ├── CollegeProgram.php
│   ├── AssessmentSession.php
│   ├── AssessmentQuestion.php
│   └── AssessmentRecommendation.php
├── Services/
│   ├── AI/
│   │   ├── OpenAiProvider.php
│   │   ├── GeminiProvider.php                  # Ready stub/implementation
│   │   └── AiAssessmentService.php             # Orchestrates 8-10 step Q&A & summary
│   ├── Colleges/
│   │   ├── IndianCollegesApiService.php        # HTTP client for anburocky3 API
│   │   ├── CollegeImportService.php            # Upserts external records safely
│   │   └── CollegeMatchingService.php          # Multi-variable scoring + Haversine distance
└── Providers/
    └── AppServiceProvider.php                  # Binds AiProviderInterface based on AI_PROVIDER
```

---

## 4. AI Provider Abstraction Contract
Bind `AiProviderInterface` in `AppServiceProvider::register()` based on `config('services.ai.provider')`:
```php
interface AiProviderInterface
{
    /**
     * Send a structured prompt and return decoded JSON array matching the expected schema.
     *
     * @param string $systemPrompt
     * @param array $messages
     * @param array $jsonSchema
     * @return array
     */
    public function generateStructuredJson(string $systemPrompt, array $messages, array $jsonSchema): array;
}
```
This guarantees zero vendor lock-in: switching from OpenAI (ChatGPT) to Gemini requires only changing `AI_PROVIDER=gemini` in `.env`.
