<?php

namespace Tests\Feature;

use App\Models\AssessmentQuestion;
use App\Models\AssessmentRecommendation;
use App\Models\AssessmentSession;
use App\Models\College;
use App\Models\CollegeProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SchemaAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_are_idempotent_and_populate_roles_users_and_colleges(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(5, Role::count());
        $this->assertSame(14, Permission::count());

        $admin = User::where('email', 'admin@eduverity.in')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->can('colleges.import_external'));

        $student = User::where('email', 'student@eduverity.in')->with('studentProfile')->firstOrFail();
        $this->assertTrue($student->isStudent());
        $this->assertTrue($student->can('assessments.take'));
        $this->assertNotNull($student->studentProfile);
        $this->assertSame('Bengaluru', $student->studentProfile->home_city);
        $this->assertSame(100, $student->studentProfile->completionPercentage());

        $token = $student->createToken('test-device');
        $this->assertNotEmpty($token->plainTextToken);

        $this->assertSame(18, College::count());
        $this->assertSame(18, College::active()->geoTagged()->count());
        $this->assertSame(54, CollegeProgram::count());
    }

    public function test_assessment_session_lifecycle_and_relationships(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'student@eduverity.in')->firstOrFail();
        $college = College::firstOrFail();

        $session = AssessmentSession::create([
            'user_id' => $student->id,
            'status' => 'in_progress',
            'target_questions_count' => 9,
            'current_step' => 1,
            'ai_provider_used' => 'openai',
            'ai_model_used' => 'gpt-4o-mini',
            'student_context_snapshot' => $student->studentProfile->toAssessmentContext(),
        ]);

        $this->assertNotEmpty($session->uuid);

        AssessmentQuestion::create([
            'assessment_session_id' => $session->id,
            'step_number' => 1,
            'category' => 'academic_strengths',
            'question_text' => 'Which subject energizes you most?',
            'question_type' => 'single_choice',
            'options' => [
                ['id' => 'A', 'label' => 'Mathematics & Algorithms'],
                ['id' => 'B', 'label' => 'Physics & Hardware'],
            ],
            'student_answer' => ['selected' => 'A'],
            'answered_at' => now(),
        ]);

        AssessmentRecommendation::create([
            'assessment_session_id' => $session->id,
            'college_id' => $college->id,
            'rank_position' => 1,
            'overall_match_score' => 92.50,
            'score_breakdown' => [
                'budget_fit' => 95,
                'location_fit' => 90,
                'stream_fit' => 95,
                'ai_personality_fit' => 90,
            ],
            'distance_km' => 12.40,
            'ai_match_explanation' => 'Strong fit for your budget and engineering focus.',
        ]);

        $this->assertSame(11, $session->progressPercentage());
        $this->assertCount(1, $session->questions);
        $this->assertCount(1, $session->recommendations);
        $this->assertSame($college->id, $session->recommendations->first()->college->id);
    }
}
