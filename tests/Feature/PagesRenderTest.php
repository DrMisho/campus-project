<?php

namespace Tests\Feature;

use App\Models\College;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PagesRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_and_auth_pages_render_cleanly(): void
    {
        $college = College::firstOrFail();

        $this->get('/')->assertOk()->assertSee('EduVerity');
        $this->get('/colleges')->assertOk()->assertSee($college->name);
        $this->get('/colleges?state=Karnataka')->assertOk()->assertSee('Karnataka');
        $this->get('/colleges/' . $college->slug)->assertOk()->assertSee($college->name);
        $this->get('/login')->assertOk()->assertSee('Sign in to EduVerity');
        $this->get('/register')->assertOk()->assertSee('Create your student account');
    }

    public function test_student_portal_pages_render_cleanly(): void
    {
        $student = User::where('email', 'student@eduverity.in')->firstOrFail();

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Top Colleges Matched to Your Profile');

        $this->actingAs($student)
            ->get(route('student.profile.edit'))
            ->assertOk()
            ->assertSee('Home Location GeoTag');
    }

    public function test_admin_console_pages_render_cleanly(): void
    {
        Http::fake([
            '*/institutions/states' => Http::response([
                'states' => [
                    ['name' => 'Karnataka', 'slug' => 'karnataka'],
                    ['name' => 'Maharashtra', 'slug' => 'maharashtra'],
                ],
            ], 200),
        ]);

        $admin = User::where('email', 'admin@eduverity.in')->firstOrFail();
        $student = User::where('email', 'student@eduverity.in')->firstOrFail();
        $college = College::firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Overview');
        $this->actingAs($admin)->get(route('admin.colleges.index'))->assertOk()->assertSee($college->name);
        $this->actingAs($admin)->get(route('admin.colleges.create'))->assertOk()->assertSee('Interactive GeoTag Picker');
        $this->actingAs($admin)->get(route('admin.colleges.edit', $college))->assertOk()->assertSee($college->name);
        $this->actingAs($admin)->get(route('admin.colleges.show', $college))->assertOk()->assertSee($college->name);
        $this->actingAs($admin)->get(route('admin.colleges-import.index'))->assertOk()->assertSee('Bulk State Chunked Import');
        $this->actingAs($admin)->get(route('admin.students.index'))->assertOk()->assertSee($student->name);
        $this->actingAs($admin)->get(route('admin.students.show', $student))->assertOk()->assertSee($student->email);
        $this->actingAs($admin)->get(route('admin.assessments.index'))->assertOk()->assertSee('AI Assessment Analytics');
    }
}
