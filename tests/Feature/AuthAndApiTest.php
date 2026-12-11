<?php

namespace Tests\Feature;

use App\Models\College;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthAndApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_student_registration_assigns_role_and_redirects_to_student_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Priya Nair',
            'email' => 'priya@example.in',
            'phone' => '+91 9876543210',
            'password' => 'SecurePass@2026',
            'password_confirmation' => 'SecurePass@2026',
        ]);

        $response->assertRedirect(route('student.dashboard'));

        $user = User::where('email', 'priya@example.in')->firstOrFail();
        $this->assertTrue($user->hasRole('student'));
        $this->assertNotNull($user->studentProfile);
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_inactive_user_is_blocked(): void
    {
        $adminResponse = $this->post('/login', [
            'email' => 'admin@eduverity.in',
            'password' => 'Password@123',
        ]);
        $adminResponse->assertRedirect(route('admin.dashboard'));

        $this->post('/logout')->assertRedirect(route('landing'));

        $student = User::where('email', 'student@eduverity.in')->firstOrFail();
        $student->update(['is_active' => false]);

        $blockedResponse = $this->post('/login', [
            'email' => 'student@eduverity.in',
            'password' => 'Password@123',
        ]);
        $blockedResponse->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sanctum_api_auth_lifecycle_and_public_colleges_endpoint(): void
    {
        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'student@eduverity.in',
            'password' => 'Password@123',
            'device_name' => 'phpunit',
        ]);

        $login->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'token_type', 'user' => ['id', 'email', 'roles']]]);

        $token = $login->json('data.token');

        $colleges = $this->getJson('/api/v1/colleges?state=Karnataka&stream=Engineering&max_budget=350000&lat=12.9716&lng=77.5946');
        $colleges->assertOk()
            ->assertJsonPath('success', true);
        $this->assertGreaterThanOrEqual(3, count($colleges->json('data.items')));
        $this->assertNotNull($colleges->json('data.items.0.distance_km'));

        $single = $this->getJson('/api/v1/colleges/rv-college-of-engineering-bengaluru');
        $single->assertOk()
            ->assertJsonPath('data.slug', 'rv-college-of-engineering-bengaluru');

        $logout = $this->withToken($token)->postJson('/api/v1/auth/logout');
        $logout->assertOk()->assertJsonPath('success', true);
    }

    public function test_rbac_blocks_students_from_admin_routes_and_allows_admin_college_crud_and_import(): void
    {
        $student = User::where('email', 'student@eduverity.in')->firstOrFail();
        $admin = User::where('email', 'admin@eduverity.in')->firstOrFail();

        // Student cannot access admin endpoints
        $this->actingAs($student)
            ->post(route('admin.colleges.store'), ['name' => 'Unauthorized'])
            ->assertForbidden();

        // Admin creates college with programs
        $createResponse = $this->actingAs($admin)->post(route('admin.colleges.store'), [
            'name' => 'New Horizon Autonomous College',
            'university_affiliation' => 'VTU',
            'institution_type' => 'Autonomous',
            'state' => 'Karnataka',
            'district' => 'Bengaluru Urban',
            'city' => 'Bengaluru',
            'latitude' => 12.9338,
            'longitude' => 77.6915,
            'website_url' => 'https://example-college.edu.in',
            'annual_tuition_min_inr' => 150000,
            'annual_tuition_max_inr' => 250000,
            'streams' => ['Engineering', 'Management'],
            'is_verified' => true,
            'is_active' => true,
            'programs' => [
                ['name' => 'B.E. Computer Science', 'level' => 'UNDER GRADUATE', 'stream' => 'Engineering', 'intake_capacity' => 180],
            ],
        ]);

        $created = College::where('name', 'New Horizon Autonomous College')->firstOrFail();
        $createResponse->assertRedirect(route('admin.colleges.edit', $created));
        $this->assertCount(1, $created->programs);
        $this->assertTrue($created->is_verified);

        // Admin toggles student status -> revokes active Sanctum tokens
        $student->createToken('mobile');
        $this->assertSame(1, $student->tokens()->count());

        $this->actingAs($admin)
            ->patch(route('admin.students.toggle-status', $student))
            ->assertRedirect();

        $this->assertFalse($student->fresh()->is_active);
        $this->assertSame(0, $student->tokens()->count());

        // Admin searches external AICTE API via proxy endpoint
        Http::fake([
            '*/institutions/search*' => Http::response([
                'total' => 1,
                'page' => 1,
                'limit' => 20,
                'results' => [
                    [
                        'id' => '1-9999999',
                        'name' => 'Sample AICTE Engineering College',
                        'university' => 'VTU',
                        'state' => 'Karnataka',
                        'district' => 'Bengaluru Urban',
                        'programmes_count' => 4,
                    ],
                ],
            ], 200),
        ]);

        $searchResponse = $this->actingAs($admin)
            ->getJson(route('admin.colleges-import.search', ['state' => 'Karnataka', 'q' => 'Engineering']));

        $searchResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.results.0.id', '1-9999999')
            ->assertJsonPath('data.results.0.already_imported', false);
    }
}
