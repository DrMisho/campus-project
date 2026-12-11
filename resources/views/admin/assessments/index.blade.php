@extends('layouts.admin')

@section('title', 'AI Assessments Analytics — EduVerity Admin')
@section('page_title', 'AI Assessment Analytics')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Total Sessions</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums">{{ number_format($metrics['total_sessions']) }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Completed</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-verity-600 tabular-nums">{{ number_format($metrics['completed_count']) }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">In Progress</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums">{{ number_format($metrics['in_progress_count']) }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Completion Rate</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums">{{ $metrics['completion_rate'] }}%</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-display font-bold text-navy-900">Assessment Sessions</h2>
            <form method="GET" action="{{ route('admin.assessments.index') }}" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All Statuses</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>In Progress</option>
                    <option value="abandoned" @selected(request('status') === 'abandoned')>Abandoned</option>
                </select>
            </form>
        </div>

        @if($sessions->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                No assessment sessions recorded yet. Sessions will populate here once the Adaptive AI Assessment Engine is connected in the final step.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Student</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Step Progress</th>
                            <th class="px-4 py-3 font-semibold">AI Model</th>
                            <th class="px-4 py-3 font-semibold">Top Match</th>
                            <th class="px-6 py-3 font-semibold text-right">Started</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($sessions as $session)
                            @php $top = $session->recommendations->first(); @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3 font-medium text-navy-900">{{ $session->user?->name ?? 'Unknown' }}</td>
                                <td class="px-4 py-3 text-xs capitalize">{{ str_replace('_', ' ', $session->status) }}</td>
                                <td class="px-4 py-3 text-xs tabular-nums">{{ $session->questions_count }} / {{ $session->target_questions_count }}</td>
                                <td class="px-4 py-3 text-xs font-mono text-slate-600">{{ $session->ai_model_used ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs text-slate-700">{{ $top?->college?->name ?? '—' }}</td>
                                <td class="px-6 py-3 text-right text-xs text-slate-500 tabular-nums">{{ $session->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($sessions->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">{{ $sessions->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
