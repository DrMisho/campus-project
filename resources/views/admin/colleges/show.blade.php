@extends('layouts.admin')

@section('title', $college->name . ' — EduVerity Admin')
@section('page_title', $college->name)

@section('header_actions')
    <a href="{{ route('admin.colleges.edit', $college) }}" class="px-3.5 py-2 text-xs font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg">
        Edit College
    </a>
    <a href="{{ route('admin.colleges.index') }}" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Directory
    </a>
@endsection

@section('content')
<div class="bg-white border border-slate-200 rounded-xl p-6 space-y-6">
    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm">
        <div>
            <dt class="text-xs text-slate-500">Location</dt>
            <dd class="mt-1 font-semibold text-navy-900">{{ $college->city ?? $college->district }}, {{ $college->state }}</dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500">Institution Type</dt>
            <dd class="mt-1 font-semibold text-navy-900">{{ $college->institution_type }}</dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500">Tuition Range</dt>
            <dd class="mt-1 font-semibold text-navy-900 tabular-nums">{{ $college->formattedTuitionRange() }}</dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500">Data Source</dt>
            <dd class="mt-1 font-semibold text-navy-900">{{ $college->data_source === 'aicte_api' ? 'AICTE API (' . $college->external_aicte_id . ')' : 'Manual' }}</dd>
        </div>
    </dl>

    @if($college->description)
        <div class="pt-5 border-t border-slate-100">
            <h2 class="text-xs font-semibold text-slate-500 mb-2">Description</h2>
            <p class="text-sm text-slate-700 leading-relaxed">{{ $college->description }}</p>
        </div>
    @endif

    <div class="pt-5 border-t border-slate-100">
        <h2 class="text-sm font-display font-bold text-navy-900 mb-3">Programs ({{ $college->programs->count() }})</h2>
        <ul class="divide-y divide-slate-100 text-sm">
            @forelse ($college->programs as $program)
                <li class="py-2.5 flex items-center justify-between">
                    <span class="font-medium text-navy-900">{{ $program->name }}</span>
                    <span class="text-xs text-slate-500">{{ $program->level }} &middot; Intake {{ $program->intake_capacity ?? '—' }}</span>
                </li>
            @empty
                <li class="py-2 text-slate-500 text-xs">No programs recorded.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
