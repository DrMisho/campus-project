<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use App\Models\College;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalColleges = College::count();
        $aicteColleges = College::where('data_source', 'aicte_api')->count();
        $manualColleges = College::where('data_source', 'manual')->count();
        $geotaggedColleges = College::geoTagged()->count();
        $verifiedColleges = College::verified()->count();

        $totalStudents = User::role('student')->count();
        $completedAssessments = AssessmentSession::where('status', 'completed')->count();
        $inProgressAssessments = AssessmentSession::where('status', 'in_progress')->count();

        $topStates = College::select('state', DB::raw('COUNT(*) as colleges_count'))
            ->groupBy('state')
            ->orderByDesc('colleges_count')
            ->limit(6)
            ->get();

        $recentStudents = User::role('student')
            ->with('studentProfile')
            ->withCount('assessmentSessions')
            ->latest()
            ->limit(6)
            ->get();

        $recentAssessments = AssessmentSession::with(['user', 'recommendations.college'])
            ->latest()
            ->limit(6)
            ->get();

        $kpis = [
            'total_colleges' => $totalColleges,
            'aicte_colleges' => $aicteColleges,
            'manual_colleges' => $manualColleges,
            'geotagged_colleges' => $geotaggedColleges,
            'geotagged_percent' => $totalColleges > 0 ? (int) round(($geotaggedColleges / $totalColleges) * 100) : 0,
            'verified_colleges' => $verifiedColleges,
            'total_students' => $totalStudents,
            'completed_assessments' => $completedAssessments,
            'in_progress_assessments' => $inProgressAssessments,
        ];

        return view('admin.dashboard', compact(
            'kpis',
            'topStates',
            'recentStudents',
            'recentAssessments',
        ));
    }
}
