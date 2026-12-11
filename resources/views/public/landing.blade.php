@extends('layouts.public')

@section('title', 'EduVerity — Unbiased Indian College Discovery & GeoTag Guidance')

@section('content')
{{-- 1. Editorial Hero with Quick Student Finder & Live Campus Visual --}}
<section class="relative bg-gradient-to-b from-white via-slate-50/70 to-slate-50 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">
            {{-- Left Column: Value Proposition & Instant College Finder --}}
            <div class="lg:col-span-7 flex flex-col justify-center">
                <p class="text-xs sm:text-sm font-semibold text-verity-700 tracking-tight mb-3">
                    100% Commission-Free &middot; Zero Paid Rankings &middot; Built for Indian Students
                </p>

                <h1 class="font-display font-extrabold text-navy-900 tracking-tight leading-[1.1] [text-wrap:balance]"
                    style="font-size: clamp(2.15rem, 3.8vw, 3.35rem);">
                    Find Your True-Fit Indian College—Guided by Truth, Never by Commissions.
                </h1>

                <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                    Compare transparent INR tuition ranges, verified placement outcomes, and exact OpenStreetMap distances across India—without ever handing your phone number to spam call centers.
                </p>

                {{-- Instant Student Quick-Finder Form (Live DB States & Streams) --}}
                <form method="GET" action="{{ route('colleges.index') }}"
                      class="mt-7 bg-white border border-slate-200 rounded-xl p-2.5 shadow-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                        <div class="sm:col-span-5 relative flex items-center">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none"></i>
                            <input type="text"
                                   name="q"
                                   placeholder="Search IIT, NIT, RVCE, Bengaluru..."
                                   aria-label="Search colleges by name or city"
                                   class="w-full pl-9 pr-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 bg-slate-50/70 border border-slate-200 rounded-lg focus:bg-white focus:border-verity-600 focus:ring-verity-600">
                        </div>

                        <div class="sm:col-span-3">
                            <select name="stream"
                                    aria-label="Filter by academic stream"
                                    class="w-full py-2.5 px-3 text-sm text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:bg-white focus:border-verity-600 focus:ring-verity-600">
                                <option value="">All Streams</option>
                                @foreach($streamCounts as $streamName => $count)
                                    <option value="{{ $streamName }}">{{ $streamName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <select name="state"
                                    aria-label="Filter by Indian state"
                                    class="w-full py-2.5 px-3 text-sm text-slate-700 bg-slate-50/70 border border-slate-200 rounded-lg focus:bg-white focus:border-verity-600 focus:ring-verity-600">
                                <option value="">All States</option>
                                @foreach($stateCounts as $item)
                                    <option value="{{ $item['state'] }}">{{ $item['state'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit"
                                    class="w-full h-full px-4 py-2.5 bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                                Search
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Primary & Secondary Actions --}}
                <div class="mt-6 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-verity-600 hover:bg-verity-700 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap shrink-0">
                            <span>Open Your Dashboard</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-verity-600 hover:bg-verity-700 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap shrink-0">
                            <span>Build Your Free Match Profile</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @endauth

                    <a href="#geotag-map-preview"
                       class="inline-flex items-center gap-2 px-4 py-3 text-sm font-semibold text-navy-900 hover:text-verity-700 transition-colors whitespace-nowrap shrink-0">
                        <i data-lucide="map-pinned" class="w-4 h-4 text-verity-600"></i>
                        <span>Explore India Campus Map</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: Editorial Campus Photography + Live Verified DB Spotlight --}}
            <div class="lg:col-span-5 flex flex-col">
                <div class="relative flex-1 min-h-[380px] lg:min-h-[430px] rounded-2xl overflow-hidden bg-navy-900 border border-slate-200/80 flex flex-col justify-end">
                    <img src="{{ asset('images/hero_indian_campus.jpg') }}"
                         alt="Students walking across a modern Indian university campus courtyard at golden hour"
                         referrerpolicy="no-referrer"
                         class="absolute inset-0 w-full h-full object-cover object-center">

                    {{-- Measured High-Contrast Scrim for Legibility --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-900/95 via-navy-900/45 to-navy-900/10"></div>

                    {{-- Live Database Featured Campus Overlay --}}
                    @if($heroCollege)
                        <div class="relative z-10 p-6 text-white">
                            <p class="text-xs font-medium text-teal-200 tracking-wide">
                                Featured Verified Campus &middot; {{ $heroCollege->city ?? $heroCollege->district }}, {{ $heroCollege->state }}
                            </p>

                            <h2 class="mt-1.5 text-lg sm:text-xl font-display font-bold text-white leading-snug">
                                <a href="{{ route('colleges.show', $heroCollege->slug) }}" class="hover:underline">
                                    {{ $heroCollege->name }}
                                </a>
                            </h2>

                            <dl class="mt-4 pt-4 border-t border-white/20 grid grid-cols-3 gap-3 text-xs">
                                <div>
                                    <dt class="text-slate-300">Annual Tuition</dt>
                                    <dd class="mt-0.5 font-semibold text-white tabular-nums">{{ $heroCollege->formattedTuitionRange() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-300">Avg Placement</dt>
                                    <dd class="mt-0.5 font-semibold text-teal-200 tabular-nums">
                                        {{ $heroCollege->avg_placement_lpa ? '₹' . number_format((float) $heroCollege->avg_placement_lpa, 1) . ' LPA' : 'Verified' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-slate-300">Placement Rate</dt>
                                    <dd class="mt-0.5 font-semibold text-white tabular-nums">
                                        {{ $heroCollege->placement_rate_percent ? number_format((float) $heroCollege->placement_rate_percent, 1) . '%' : 'Audited' }}
                                    </dd>
                                </div>
                            </dl>

                            <div class="mt-4 flex items-center justify-between text-xs">
                                <span class="text-slate-300">{{ $heroCollege->institution_type }} &middot; Live Directory Data</span>
                                <a href="{{ route('colleges.show', $heroCollege->slug) }}"
                                   class="font-semibold text-teal-200 hover:text-white inline-flex items-center gap-1 whitespace-nowrap">
                                    <span>Inspect Campus</span>
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Full-Width Live Database Metrics Strip --}}
        <div class="mt-12 pt-8 border-t border-slate-200/80 grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
                <p class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tabular-nums">{{ number_format($stats['total_colleges']) }}</p>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">Active Colleges in Database</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-display font-bold text-verity-600 tabular-nums">{{ number_format($stats['verified_colleges']) }}</p>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">Verified Tuition &amp; Placements</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tabular-nums">{{ number_format($stats['total_programs']) }}</p>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">Degree Programs Indexed</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tabular-nums">{{ number_format($stats['states_covered']) }} States</p>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">+ 39,268 AICTE Registry Ready</p>
            </div>
        </div>
    </div>
</section>

{{-- 2. Interactive Student Stream & Budget Explorer (100% Live DB) --}}
<section class="py-16 lg:py-20 bg-white border-b border-slate-200/80"
         x-data="landingCollegeExplorer(@js($explorerColleges))">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold text-verity-700 mb-2">Live Interactive Directory Preview</p>
                <h2 class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tracking-tight">
                    Explore verified colleges by stream &amp; annual budget
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600">
                    Filter live database records instantly—see honest fee ranges, placement averages, and degree counts before you commit.
                </p>
            </div>

            {{-- Budget Bracket Filter --}}
            <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-lg self-start lg:self-auto shrink-0">
                <button type="button"
                        @click="budget = 'all'"
                        :class="budget === 'all' ? 'bg-white text-navy-900 shadow-xs' : 'text-slate-600 hover:text-navy-900'"
                        class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap">
                    Any Budget
                </button>
                <button type="button"
                        @click="budget = 'under_150k'"
                        :class="budget === 'under_150k' ? 'bg-white text-navy-900 shadow-xs' : 'text-slate-600 hover:text-navy-900'"
                        class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap">
                    Under ₹1.5L/yr
                </button>
                <button type="button"
                        @click="budget = 'under_300k'"
                        :class="budget === 'under_300k' ? 'bg-white text-navy-900 shadow-xs' : 'text-slate-600 hover:text-navy-900'"
                        class="px-3 py-1.5 text-xs font-semibold rounded-md transition-colors whitespace-nowrap">
                    Under ₹3L/yr
                </button>
            </div>
        </div>

        {{-- Interactive Stream Tabs --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-8 border-b border-slate-200">
            <button type="button"
                    @click="stream = 'all'"
                    :class="stream === 'all' ? 'border-verity-600 text-navy-900 font-semibold' : 'border-transparent text-slate-500 hover:text-navy-900 font-medium'"
                    class="pb-3 px-1 mr-4 text-sm border-b-2 transition-colors whitespace-nowrap shrink-0">
                All Streams ({{ $stats['total_colleges'] }})
            </button>
            @foreach($streamCounts as $streamName => $count)
                <button type="button"
                        @click="stream = @js($streamName)"
                        :class="stream === @js($streamName) ? 'border-verity-600 text-navy-900 font-semibold' : 'border-transparent text-slate-500 hover:text-navy-900 font-medium'"
                        class="pb-3 px-1 mr-4 text-sm border-b-2 transition-colors whitespace-nowrap shrink-0">
                    {{ $streamName }} ({{ $count }})
                </button>
            @endforeach
        </div>

        {{-- Filtered College Grid --}}
        <div x-show="visibleColleges.length === 0" x-cloak class="bg-slate-50 border border-slate-200 rounded-xl p-10 text-center">
            <p class="text-base font-display font-bold text-navy-900">No campuses match that stream &amp; budget bracket yet.</p>
            <p class="mt-1 text-sm text-slate-600">Try selecting "Any Budget" or browse the complete directory.</p>
            <button type="button" @click="stream = 'all'; budget = 'all'"
                    class="mt-4 px-4 py-2 bg-navy-900 text-white text-xs font-semibold rounded-lg">
                Reset Preview Filters
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="college in visibleColleges" :key="college.id">
                <article class="bg-white border border-slate-200 hover:border-verity-600/50 rounded-xl p-6 flex flex-col justify-between transition-colors">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <template x-if="college.logo_url">
                                    <img :src="college.logo_url" :alt="college.name" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                </template>
                                <template x-if="!college.logo_url">
                                    <div class="w-10 h-10 rounded-lg bg-navy-50 text-navy-900 font-display font-bold text-sm flex items-center justify-center shrink-0"
                                         x-text="college.initials"></div>
                                </template>
                                <div class="min-w-0">
                                    <p class="text-xs text-slate-500 truncate" x-text="(college.city ? college.city + ', ' : '') + college.state"></p>
                                    <p class="text-xs text-slate-500 truncate" x-text="college.institution_type"></p>
                                </div>
                            </div>
                            <span x-show="college.is_verified" class="text-xs font-semibold text-emerald-700 whitespace-nowrap shrink-0">Verified</span>
                        </div>

                        <h3 class="mt-4 font-display font-bold text-lg text-navy-900 leading-snug">
                            <a :href="college.url" class="hover:text-verity-600 transition-colors" x-text="college.name"></a>
                        </h3>

                        <p x-show="college.university_affiliation" class="mt-1 text-xs text-slate-500 truncate" x-text="college.university_affiliation"></p>

                        <dl class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-xs text-slate-500">Annual Tuition</dt>
                                <dd class="mt-0.5 font-semibold text-navy-900 tabular-nums" x-text="college.tuition_label"></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Avg Placement</dt>
                                <dd class="mt-0.5 font-semibold text-verity-700 tabular-nums"
                                    x-text="college.avg_placement_lpa ? '₹' + Number(college.avg_placement_lpa).toFixed(1) + ' LPA' : 'Pending'"></dd>
                            </div>
                        </dl>

                        <p x-show="college.streams.length > 0" class="mt-4 text-xs text-slate-500 truncate" x-text="college.streams.join(' · ')"></p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500 tabular-nums" x-text="college.programs_count + ' listed programs'"></span>
                        <a :href="college.url" class="font-semibold text-navy-900 hover:text-verity-600 inline-flex items-center gap-1 whitespace-nowrap">
                            <span>View Details</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            </template>
        </div>

        <div class="mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-slate-100">
            <p class="text-sm text-slate-600">
                Showing <span class="font-semibold text-navy-900 tabular-nums" x-text="visibleColleges.length"></span>
                of <span class="font-semibold text-navy-900 tabular-nums" x-text="filteredCount"></span> matching campuses in the database.
            </p>
            <a href="{{ route('colleges.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-verity-600 hover:text-verity-700 whitespace-nowrap">
                <span>Browse Full Directory ({{ $stats['total_colleges'] }} Campuses)</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

{{-- 3. Interactive GeoTag India Map Showcase (Live OpenStreetMap + Leaflet) --}}
<section id="geotag-map-preview" class="py-16 lg:py-20 bg-slate-50 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
            {{-- Left: State Directory & GeoTag Explanation --}}
            <div class="lg:col-span-5 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-semibold text-verity-700 mb-2">Interactive OpenStreetMap GeoTagging</p>
                    <h2 class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tracking-tight">
                        See where every campus actually sits before you apply
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                        Many listings advertise "Bengaluru" or "Delhi NCR" while sitting 55 km outside city transit. Every mapped EduVerity campus stores verified coordinates and computes exact km distance from your home pin.
                    </p>

                    <div class="mt-7">
                        <h3 class="text-xs font-semibold text-slate-600 mb-3">Browse live indexed states</h3>
                        <div class="grid grid-cols-2 gap-2.5">
                            @foreach($stateCounts as $item)
                                <a href="{{ route('colleges.index', ['state' => $item['state']]) }}"
                                   class="bg-white border border-slate-200 hover:border-verity-600 rounded-lg px-4 py-3 flex items-center justify-between transition-colors">
                                    <span class="text-sm font-semibold text-navy-900 truncate">{{ $item['state'] }}</span>
                                    <span class="text-xs font-semibold text-verity-700 tabular-nums shrink-0 ml-2">{{ $item['count'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-7 pt-5 border-t border-slate-200 flex items-center justify-between gap-4">
                    <span class="text-xs text-slate-500 tabular-nums">{{ $stats['geotagged_colleges'] }} campuses plotted live</span>
                    <a href="{{ route('colleges.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-900 hover:text-verity-600 whitespace-nowrap">
                        <span>Open Directory Filters</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            {{-- Right: Live Interactive Leaflet Map --}}
            <div class="lg:col-span-7 flex flex-col">
                <div class="flex-1 bg-white border border-slate-200 rounded-2xl overflow-hidden flex flex-col">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-700">Click any teal pin to inspect annual tuition &amp; placement data</span>
                        <span class="font-semibold text-navy-900 tabular-nums">{{ $stats['geotagged_colleges'] }} GeoTagged</span>
                    </div>
                    <div id="landing-geotag-map" class="w-full min-h-[380px] flex-1 z-10 bg-slate-100"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. Comparison Section: Traditional Portals vs EduVerity --}}
<section id="why-unbiased" class="py-16 lg:py-20 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <p class="text-xs font-semibold text-verity-700 mb-2">Student-First Architecture</p>
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tracking-tight">
                Why students lose trust in traditional college portals
            </h2>
            <p class="mt-3 text-slate-600 leading-relaxed">
                Most admission websites make money by auctioning student phone numbers and pushing paying private colleges to the top. EduVerity flips the incentive completely.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 sm:p-8">
                <h3 class="text-lg font-display font-bold text-slate-900 pb-4 border-b border-slate-200">
                    Traditional Lead-Gen Portals
                </h3>
                <ul class="mt-5 space-y-4 text-sm text-slate-600">
                    <li class="flex items-start gap-3">
                        <i data-lucide="x-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-slate-800">Paid Sponsored Rankings:</strong> Colleges paying higher commissions appear above better-fitting public or autonomous institutes.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="x-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-slate-800">Relentless Spam Calls:</strong> Entering your mobile number triggers dozens of cold calls from aggressive admission brokers.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="x-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-slate-800">Inflated Placement Claims:</strong> Outlier international packages mask the real median salary and total hostel + tuition burden.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="x-circle" class="w-5 h-5 text-red-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-slate-800">No Distance Reality:</strong> Listings claim metro cities even when campuses sit far outside daily transit corridors.</span>
                    </li>
                </ul>
            </div>

            <div class="bg-navy-900 text-slate-100 border border-navy-800 rounded-xl p-6 sm:p-8">
                <h3 class="text-lg font-display font-bold text-white pb-4 border-b border-navy-800">
                    The EduVerity Standard
                </h3>
                <ul class="mt-5 space-y-4 text-sm text-slate-200">
                    <li class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-verity-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-white">100% Unbiased Matching:</strong> Rankings weigh your actual INR budget, academic stream, distance, and goals—never college ad spend.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-verity-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-white">Zero Lead Selling:</strong> Your contact details stay private inside your student portal and are never shared with third-party agents.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-verity-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-white">Full Fee Transparency:</strong> Side-by-side annual tuition ranges, hostel costs, and placement rates grounded in official AICTE records.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-verity-500 shrink-0 mt-0.5"></i>
                        <span><strong class="text-white">Exact GeoTag Mapping:</strong> Every mapped college shows exact OpenStreetMap coordinates and straight-line km from your home city.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 5. How It Works: 5-Step Flow --}}
<section id="how-it-works" class="py-16 lg:py-20 bg-slate-50 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <p class="text-xs font-semibold text-verity-700 mb-2">Clear 5-Step Process</p>
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tracking-tight">
                How EduVerity narrows 39,000+ colleges down to your real shortlist
            </h2>
        </div>

        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
            @foreach ([
                ['num' => '01', 'title' => 'Set Your Profile', 'desc' => 'Enter your academic stream, entrance scores, realistic annual INR budget, and home city pin.'],
                ['num' => '02', 'title' => 'Adaptive Diagnostic', 'desc' => 'Clarify your learning style, loan comfort, relocation flexibility, and career priorities.'],
                ['num' => '03', 'title' => 'Weighted Scoring', 'desc' => 'Transparent scoring across Budget (30%), Stream (25%), Location (20%), and Fit (25%).'],
                ['num' => '04', 'title' => 'GeoTag Campus Map', 'desc' => 'Inspect every shortlisted campus on OpenStreetMap with exact distance in kilometers.'],
                ['num' => '05', 'title' => 'Honest Shortlist', 'desc' => 'Compare tuition, hostel fees, and programs side-by-side before spending on applications.'],
            ] as $step)
                <li class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col justify-between">
                    <div>
                        <span class="font-display font-bold text-sm text-verity-600 tabular-nums">{{ $step['num'] }}.</span>
                        <h3 class="mt-2 font-display font-bold text-navy-900 text-base">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 6. Editorial Student Outcomes Visual Banner --}}
<section id="for-students" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-navy-900 rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <div class="lg:col-span-7 p-8 sm:p-10 lg:p-12 flex flex-col justify-center text-white">
                <p class="text-xs font-semibold text-teal-300 mb-2">Built for long-term student outcomes</p>
                <h2 class="text-2xl sm:text-3xl font-display font-bold tracking-tight [text-wrap:balance]">
                    Make your biggest education decision with clarity—not sales pressure
                </h2>
                <p class="mt-4 text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl">
                    Create your private student profile in 2 minutes to save your budget ceiling, pin your home city on OpenStreetMap, and see unbiased college fit rankings tailored to your stream.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-verity-600 hover:bg-verity-500 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                            <span>Go to Your Portal</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-verity-600 hover:bg-verity-500 text-white text-sm font-semibold rounded-lg transition-colors whitespace-nowrap">
                            <span>Create Free Student Account</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('colleges.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-3 text-sm font-semibold text-slate-200 hover:text-white transition-colors whitespace-nowrap">
                            <span>Browse Directory First</span>
                        </a>
                    @endauth
                </div>
            </div>

            <div class="lg:col-span-5 relative min-h-[260px] lg:min-h-full bg-navy-800">
                <img src="{{ asset('images/student_guidance_banner.jpg') }}"
                     alt="Indian students researching colleges together in a sunlit modern university library"
                     referrerpolicy="no-referrer"
                     class="w-full h-full object-cover object-center">
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('landingCollegeExplorer', (colleges) => ({
        allColleges: colleges || [],
        stream: 'all',
        budget: 'all',
        get filteredColleges() {
            return this.allColleges.filter((c) => {
                const matchesStream = this.stream === 'all' || (Array.isArray(c.streams) && c.streams.includes(this.stream));
                if (!matchesStream) return false;

                if (this.budget === 'under_150k') {
                    return c.annual_tuition_min !== null && Number(c.annual_tuition_min) <= 150000;
                }
                if (this.budget === 'under_300k') {
                    return c.annual_tuition_min !== null && Number(c.annual_tuition_min) <= 300000;
                }
                return true;
            });
        },
        get filteredCount() {
            return this.filteredColleges.length;
        },
        get visibleColleges() {
            return this.filteredColleges.slice(0, 6);
        },
    }));
});

document.addEventListener('DOMContentLoaded', () => {
    const mapEl = document.getElementById('landing-geotag-map');
    const markers = @json($mapMarkers);
    if (!mapEl || !window.L || !Array.isArray(markers)) return;

    const map = L.map(mapEl, { scrollWheelZoom: false }).setView([20.5937, 78.9629], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const bounds = [];
    markers.forEach((c) => {
        const icon = L.divIcon({
            className: 'eduverity-pin',
            html: '<div style="width:14px;height:14px;border-radius:9999px;background:#0D9488;border:2px solid #ffffff;box-shadow:0 1px 4px rgba(15,41,74,0.45);"></div>',
            iconSize: [14, 14],
            iconAnchor: [7, 7],
        });

        const popupEl = document.createElement('div');
        popupEl.className = 'text-xs space-y-1';

        const title = document.createElement('div');
        title.className = 'font-bold text-slate-900 text-sm';
        title.textContent = c.name;

        const meta = document.createElement('div');
        meta.className = 'text-slate-600';
        meta.textContent = `${c.city ? c.city + ', ' : ''}${c.state} · ${c.institution_type}`;

        const fee = document.createElement('div');
        fee.className = 'font-semibold text-teal-700';
        fee.textContent = c.placement ? `${c.tuition} · Avg ${c.placement}` : c.tuition;

        const link = document.createElement('a');
        link.href = c.url;
        link.className = 'inline-block mt-1 font-semibold text-slate-900 underline';
        link.textContent = 'Inspect Campus →';

        popupEl.append(title, meta, fee, link);

        L.marker([c.latitude, c.longitude], { icon })
            .addTo(map)
            .bindPopup(popupEl);

        bounds.push([c.latitude, c.longitude]);
    });

    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [32, 32], maxZoom: 6 });
    }
});
</script>
@endpush
