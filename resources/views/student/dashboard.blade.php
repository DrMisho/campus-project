@extends('layouts.student')

@section('title', 'Student Dashboard — EduVerity')
@section('page_title', 'Welcome back, ' . $user->name)

@section('content')
<div class="space-y-8">
    {{-- Profile Readiness & Quick Overview --}}
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex-1 max-w-xl">
                <div class="flex items-center justify-between text-sm mb-2">
                    <span class="font-display font-bold text-navy-900">Academic &amp; GeoTag Profile Readiness</span>
                    <span class="font-semibold text-verity-600 tabular-nums">{{ $profileCompletion }}%</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-verity-600 rounded-full transition-all" style="width: {{ $profileCompletion }}%"></div>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    @if($profileCompletion < 100)
                        Add your annual budget, preferred Indian states, and home city pin to unlock exact Haversine campus distances.
                    @else
                        Your profile is complete—every match below reflects your stream, budget ceiling, and distance from {{ $profile->home_city }}.
                    @endif
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('student.profile.edit') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-navy-900 hover:bg-navy-800 text-white text-xs sm:text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                    <span>{{ $profileCompletion < 100 ? 'Complete Profile' : 'Edit Profile & Budget' }}</span>
                </a>
            </div>
        </div>

        <dl class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-2 lg:grid-cols-4 gap-5 text-sm">
            <div>
                <dt class="text-xs text-slate-500">Target Stream</dt>
                <dd class="mt-1 font-semibold text-navy-900">{{ $profile->academic_stream ?: 'Not set' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Annual Budget Ceiling</dt>
                <dd class="mt-1 font-semibold text-navy-900 tabular-nums">
                    {{ $profile->annual_budget_max_inr ? '₹' . number_format($profile->annual_budget_max_inr) . ' / yr' : 'Not set' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Home Location</dt>
                <dd class="mt-1 font-semibold text-navy-900">
                    {{ $profile->home_city ? $profile->home_city . ($profile->home_state ? ', ' . $profile->home_state : '') : 'Not pinned' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Preferred States</dt>
                <dd class="mt-1 font-semibold text-navy-900 truncate">
                    {{ !empty($profile->preferred_states) ? implode(', ', array_slice($profile->preferred_states, 0, 2)) . (count($profile->preferred_states) > 2 ? ' +' . (count($profile->preferred_states) - 2) : '') : 'All India' }}
                </dd>
            </div>
        </dl>
    </section>

    {{-- Adaptive AI Assessment Status Banner (Deferred to Final AI Step) --}}
    <section class="bg-navy-900 text-white rounded-xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold text-verity-500">Adaptive Diagnostic Engine</p>
            <h2 class="mt-1.5 text-xl sm:text-2xl font-display font-bold tracking-tight">
                Personalized 9-Step AI Assessment
            </h2>
            <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                Your profile context and matching engine are already active below. The live Adaptive AI Question Wizard will activate here once the AI provider step is connected.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('colleges.index', ['state' => $profile->home_state, 'stream' => $profile->academic_stream, 'max_budget' => $profile->annual_budget_max_inr]) }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-verity-600 hover:bg-verity-500 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                <i data-lucide="map-pinned" class="w-4 h-4"></i>
                <span>Explore Matched Map</span>
            </a>
        </div>
    </section>

    {{-- Top Profile-Matched Colleges --}}
    <section>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-display font-bold text-navy-900">Top Colleges Matched to Your Profile</h2>
                <p class="text-xs text-slate-500">Ranked by annual budget fit, stream alignment, and Haversine campus distance.</p>
            </div>
            <a href="{{ route('colleges.index') }}" class="text-xs font-semibold text-verity-600 hover:text-verity-700">View all &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($profileMatches as $idx => $match)
                @php
                    $college = $match['college'];
                    $breakdown = $match['score_breakdown'];
                @endphp
                <article class="bg-white border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-xs text-slate-500">
                                    #{{ $idx + 1 }} Match &middot; {{ $college->city ?? $college->district }}, {{ $college->state }}
                                    @if($match['distance_km'] !== null)
                                        &middot; <span class="tabular-nums font-medium text-slate-700">{{ number_format($match['distance_km'], 0) }} km away</span>
                                    @endif
                                </p>
                                <h3 class="mt-1 font-display font-bold text-base text-navy-900 leading-snug">
                                    <a href="{{ route('colleges.show', $college->slug) }}" class="hover:text-verity-600 transition-colors">
                                        {{ $college->name }}
                                    </a>
                                </h3>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xl font-display font-extrabold text-verity-600 tabular-nums">{{ number_format($match['overall_match_score'], 0) }}%</span>
                                <span class="block text-[11px] text-slate-500">Score</span>
                            </div>
                        </div>

                        <p class="mt-3 text-xs text-slate-600 leading-relaxed">{{ $match['ai_match_explanation'] }}</p>

                        <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-3 gap-3 text-xs">
                            <div>
                                <span class="text-slate-500 block">Budget Fit</span>
                                <span class="font-semibold text-navy-900 tabular-nums">{{ number_format($breakdown['budget_fit'], 0) }}%</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Stream Fit</span>
                                <span class="font-semibold text-navy-900 tabular-nums">{{ number_format($breakdown['stream_fit'], 0) }}%</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block">Location Fit</span>
                                <span class="font-semibold text-navy-900 tabular-nums">{{ number_format($breakdown['location_fit'], 0) }}%</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-navy-900 tabular-nums">{{ $college->formattedTuitionRange() }}</span>
                        <a href="{{ route('colleges.show', $college->slug) }}" class="font-semibold text-verity-600 hover:text-verity-700">
                            Inspect Campus &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Assessment History --}}
    @if($completedSessions->isNotEmpty())
        <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-display font-bold text-navy-900">Past Diagnostic Assessments</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Date</th>
                            <th class="px-4 py-3 font-semibold">Student Archetype</th>
                            <th class="px-4 py-3 font-semibold">Top College</th>
                            <th class="px-6 py-3 font-semibold text-right">Match Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($completedSessions as $session)
                            @php $topRec = $session->recommendations->first(); @endphp
                            <tr>
                                <td class="px-6 py-3 text-xs text-slate-600 tabular-nums">{{ $session->completed_at?->format('d M Y') ?? $session->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3 font-medium text-navy-900">{{ $session->ai_diagnostic_summary['student_archetype'] ?? 'Completed Session' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $topRec?->college?->name ?? '—' }}</td>
                                <td class="px-6 py-3 text-right font-semibold text-verity-600 tabular-nums">{{ $topRec ? number_format((float) $topRec->overall_match_score, 0) . '%' : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
