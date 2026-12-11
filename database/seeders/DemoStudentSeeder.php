<?php

namespace Database\Seeders;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoStudentSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::updateOrCreate(
            ['email' => 'student@eduverity.in'],
            [
                'name' => 'Aarav Kulkarni',
                'phone' => '+91 9845012345',
                'password' => Hash::make('Password@123'),
                'is_active' => true,
                'access_tier' => 'free',
                'email_verified_at' => now(),
            ],
        );

        $student->syncRoles(['student']);

        StudentProfile::updateOrCreate(
            ['user_id' => $student->id],
            [
                'current_education_level' => '12th Grade',
                'academic_stream' => 'Engineering',
                'academic_percentage' => 89.50,
                'entrance_exams' => [
                    ['name' => 'JEE Main', 'score' => '93.4 percentile'],
                    ['name' => 'KCET', 'score' => 'Rank 3,420'],
                ],
                'annual_budget_min_inr' => 100000,
                'annual_budget_max_inr' => 350000,
                'preferred_states' => ['Karnataka', 'Tamil Nadu', 'Maharashtra', 'Telangana'],
                'home_city' => 'Bengaluru',
                'home_state' => 'Karnataka',
                'home_latitude' => 12.9715987,
                'home_longitude' => 77.5945627,
                'career_interests' => ['Software Engineering', 'AI & Machine Learning', 'Product Engineering'],
                'skill_tags' => ['Python', 'Mathematics', 'Problem Solving', 'Web Development'],
                'expected_graduation_year' => 2030,
            ],
        );
    }
}
