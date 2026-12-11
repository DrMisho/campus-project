<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\Colleges\CollegeMatchingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function __construct(
        private readonly CollegeMatchingService $matchingService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studentProfile()->firstOrCreate(['user_id' => $user->id]);

        $sessions = $user->assessmentSessions()
            ->with(['recommendations.college'])
            ->limit(10)
            ->get();

        $inProgressSession = $sessions->firstWhere('status', 'in_progress');
        $completedSessions = $sessions->where('status', 'completed')->values();

        // Preview top profile-based matches immediately (AI diagnostic overlay plugs in on final step)
        $profileMatches = $this->matchingService->rankCollegesForStudent($profile, limit: 4);

        return view('student.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'profileCompletion' => $profile->completionPercentage(),
            'inProgressSession' => $inProgressSession,
            'completedSessions' => $completedSessions,
            'profileMatches' => $profileMatches,
        ]);
    }
}
