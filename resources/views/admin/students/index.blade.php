@extends('layouts.admin')

@section('title', 'Students Management — EduVerity Admin')
@section('page_title', 'Registered Students')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.students.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[220px]">
            <label for="student-search" class="block text-xs font-medium text-slate-600 mb-1">Search Student</label>
            <input id="student-search" type="text" name="q" value="{{ request('q') }}" placeholder="Name, email, or phone..."
                   class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
        </div>
        <div class="w-44">
            <label for="student-status" class="block text-xs font-medium text-slate-600 mb-1">Account Status</label>
            <select id="student-status" name="is_active" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                <option value="">All</option>
                <option value="1" @selected(request('is_active') === '1')>Active</option>
                <option value="0" @selected(request('is_active') === '0')>Inactive</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-lg">Filter</button>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Student</th>
                        <th class="px-4 py-3.5 font-semibold">Academic Stream</th>
                        <th class="px-4 py-3.5 font-semibold">Home City</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Max Budget</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Assessments</th>
                        <th class="px-4 py-3.5 font-semibold">Status</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5">
                                <a href="{{ route('admin.students.show', $student) }}" class="font-semibold text-navy-900 hover:text-verity-600">{{ $student->name }}</a>
                                <p class="text-xs text-slate-500">{{ $student->email }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">{{ $student->studentProfile?->academic_stream ?? '—' }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">{{ $student->studentProfile?->home_city ?? '—' }}</td>
                            <td class="px-4 py-3.5 text-right text-xs font-medium text-navy-900 tabular-nums">
                                {{ $student->studentProfile?->annual_budget_max_inr ? '₹' . number_format($student->studentProfile->annual_budget_max_inr) : '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-right text-xs tabular-nums text-slate-700">{{ $student->assessment_sessions_count }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold {{ $student->is_active ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $student->is_active ? 'Active' : 'Inactive' }}
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-3 text-xs font-semibold">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-verity-600 hover:underline">Inspect</a>
                                <form method="POST" action="{{ route('admin.students.toggle-status', $student) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="{{ $student->is_active ? 'text-red-600 hover:text-red-700' : 'text-emerald-700 hover:text-emerald-800' }}">
                                        {{ $student->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">{{ $students->links() }}</div>
        @endif
    </div>
</div>
@endsection
