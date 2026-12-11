<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::role('student')
            ->with('studentProfile')
            ->withCount('assessmentSessions');

        if ($search = trim((string) $request->query('q', ''))) {
            $like = '%' . $search . '%';
            $query->where(function ($sub) use ($like): void {
                $sub->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like);
            });
        }

        if ($request->filled('is_active') && in_array($request->query('is_active'), ['0', '1'], true)) {
            $query->where('is_active', $request->query('is_active') === '1');
        }

        $students = $query->latest()->paginate(20)->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function show(User $user): View
    {
        abort_unless($user->hasRole('student'), 404);

        $user->load([
            'studentProfile',
            'assessmentSessions.recommendations.college',
        ]);

        return view('admin.students.show', ['student' => $user]);
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        abort_unless($user->hasRole('student'), 403);

        $user->is_active = ! $user->is_active;
        $user->save();

        if (! $user->is_active) {
            $user->tokens()->delete();
        }

        $stateLabel = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('status', "Student account \"{$user->name}\" has been {$stateLabel}.");
    }
}
