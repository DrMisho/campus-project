<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $query = AssessmentSession::with(['user', 'recommendations.college'])
            ->withCount('questions');

        if ($status = trim((string) $request->query('status', ''))) {
            if (in_array($status, ['in_progress', 'completed', 'abandoned'], true)) {
                $query->where('status', $status);
            }
        }

        $sessions = $query->latest()->paginate(20)->withQueryString();

        $totalSessions = AssessmentSession::count();
        $completedCount = AssessmentSession::where('status', 'completed')->count();
        $inProgressCount = AssessmentSession::where('status', 'in_progress')->count();

        $metrics = [
            'total_sessions' => $totalSessions,
            'completed_count' => $completedCount,
            'in_progress_count' => $inProgressCount,
            'completion_rate' => $totalSessions > 0 ? (int) round(($completedCount / $totalSessions) * 100) : 0,
        ];

        return view('admin.assessments.index', compact('sessions', 'metrics'));
    }
}
