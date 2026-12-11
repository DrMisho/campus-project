@extends('layouts.public')

@section('title', 'Explore Indian Colleges & GeoTag Map — EduVerity')

@section('content')
<div
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="collegeDirectory(@js($mapColleges))"
>
    {{-- Page Header & View Switcher --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-navy-900 tracking-tight">
                Indian College Directory
            </h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Showing <span class="font-semibold text-navy-900 tabular-nums">{{ $colleges->total() }}</span> active institutions &middot;
                <span class="tabular-nums">{{ count($mapColleges) }}</span> mapped on OpenStreetMap
            </p>
        </div>

        <div class="inline-flex items-center p-1 bg-slate-200/70 rounded-lg self-start md:self-auto" role="tablist" aria-label="Directory display mode">
            <button
                type="button"
                role="tab"
                :aria-selected="viewMode === 'grid'"
                @click="switchView('grid')"
                :class="viewMode === 'grid' ? 'bg-white text-navy-900 shadow-sm' : 'text-slate-600 hover:text-navy-900'"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-md transition-colors whitespace-nowrap"
            >
                <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                <span>Grid View</span>
            </button>
            <button
                type="button"
                role="tab"
                :aria-selected="viewMode === 'map'"
                @click="switchView('map')"
                :class="viewMode === 'map' ? 'bg-white text-navy-900 shadow-sm' : 'text-slate-600 hover:text-navy-900'"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-md transition-colors whitespace-nowrap"
            >
                <i data-lucide="map" class="w-3.5 h-3.5"></i>
                <span>Interactive Map View</span>
            </button>
        </div>
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('colleges.index') }}" class="mt-6 bg-white border border-slate-200 rounded-xl p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="lg:col-span-2">
                <label for="filter-q" class="block text-xs font-medium text-slate-600 mb-1">Search College, City or University</label>
                <input
                    id="filter-q"
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="e.g., IIT, RVCE, Pune, VTU..."
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <div>
                <label for="filter-state" class="block text-xs font-medium text-slate-600 mb-1">State</label>
                <select id="filter-state" name="state" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All States</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}" @selected(request('state') === $state)>{{ $state }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-stream" class="block text-xs font-medium text-slate-600 mb-1">Stream</label>
                <select id="filter-stream" name="stream" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All Streams</option>
                    @foreach ($streams as $stream)
                        <option value="{{ $stream }}" @selected(request('stream') === $stream)>{{ $stream }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-type" class="block text-xs font-medium text-slate-600 mb-1">Institution Type</label>
                <select id="filter-type" name="type" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All Types</option>
                    @foreach ($institutionTypes as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-budget" class="block text-xs font-medium text-slate-600 mb-1">Max Annual Fee (INR)</label>
                <input
                    id="filter-budget"
                    type="number"
                    name="max_budget"
                    min="0"
                    step="25000"
                    value="{{ request('max_budget') }}"
                    placeholder="e.g., 300000"
                    class="w-full rounded-lg border-slate-300 text-sm tabular-nums focus:border-verity-600 focus:ring-verity-600"
                >
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <label class="inline-flex items-center gap-2 text-xs sm:text-sm text-slate-700">
                <input type="checkbox" name="verified_only" value="1" @checked(request()->boolean('verified_only')) class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                <span>Show Verified Colleges Only</span>
            </label>

            <div class="flex items-center gap-2.5">
                @if(request()->hasAny(['q', 'state', 'stream', 'type', 'max_budget', 'verified_only']))
                    <a href="{{ route('colleges.index') }}" class="px-3.5 py-2 text-xs font-medium text-slate-600 hover:text-navy-900 border border-slate-200 rounded-lg">
                        Reset Filters
                    </a>
                @endif
                <button type="submit" class="px-4 py-2 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-lg transition-colors">
                    Apply Filters
                </button>
            </div>
        </div>
    </form>

    {{-- Interactive Leaflet Map View --}}
    <div x-show="viewMode === 'map'" x-cloak class="mt-6">
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-200 flex items-center justify-between text-xs text-slate-600">
                <span>Click any teal campus pin to inspect tuition, type, and full college profile.</span>
                <span class="font-semibold text-navy-900 tabular-nums" x-text="`${markers.length} GeoTagged Campuses`"></span>
            </div>
            <div id="directory-leaflet-map" class="w-full h-[540px] z-10"></div>
        </div>
    </div>

    {{-- Grid View --}}
    <div x-show="viewMode === 'grid'" class="mt-6">
        @if ($colleges->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-12 text-center">
                <h2 class="text-lg font-display font-bold text-navy-900">No colleges matched your filters</h2>
                <p class="mt-2 text-sm text-slate-600">Try raising your maximum annual budget or clearing the state filter.</p>
                <a href="{{ route('colleges.index') }}" class="mt-5 inline-flex items-center px-4 py-2 bg-navy-900 text-white text-sm font-semibold rounded-lg">
                    Reset All Filters
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($colleges as $college)
                    <article class="bg-white border border-slate-200 hover:border-slate-300 rounded-xl p-6 flex flex-col justify-between transition-colors">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($college->logoUrl())
                                        <img src="{{ $college->logoUrl() }}" alt="{{ $college->name }} logo" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-navy-50 text-navy-900 font-display font-bold text-sm flex items-center justify-center shrink-0">
                                            {{ $college->initials() }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-xs text-slate-500 truncate">
                                            {{ $college->city ?? $college->district }}, {{ $college->state }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            {{ $college->institution_type }}
                                            @if($college->established_year)
                                                &middot; Est. {{ $college->established_year }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @if($college->is_verified)
                                    <span class="text-xs font-semibold text-emerald-700 shrink-0">Verified</span>
                                @endif
                            </div>

                            <h2 class="mt-4 font-display font-bold text-lg text-navy-900 leading-snug">
                                <a href="{{ route('colleges.show', $college->slug) }}" class="hover:text-verity-600 transition-colors">
                                    {{ $college->name }}
                                </a>
                            </h2>

                            @if($college->university_affiliation)
                                <p class="mt-1 text-xs text-slate-500 truncate">{{ $college->university_affiliation }}</p>
                            @endif

                            <dl class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <dt class="text-xs text-slate-500">Annual Tuition</dt>
                                    <dd class="mt-0.5 font-semibold text-navy-900 tabular-nums">{{ $college->formattedTuitionRange() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-slate-500">Avg Placement</dt>
                                    <dd class="mt-0.5 font-semibold text-navy-900 tabular-nums">
                                        {{ $college->avg_placement_lpa ? '₹' . number_format((float) $college->avg_placement_lpa, 1) . ' LPA' : 'Pending' }}
                                    </dd>
                                </div>
                            </dl>

                            @if(!empty($college->streams))
                                <p class="mt-4 text-xs text-slate-500">
                                    {{ implode(' · ', $college->streams) }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">
                                {{ $college->hasCoordinates() ? 'GeoTagged Campus' : 'Coordinates Pending' }}
                            </span>
                            <a href="{{ route('colleges.show', $college->slug) }}" class="font-semibold text-verity-600 hover:text-verity-700 inline-flex items-center gap-1">
                                <span>Explore Campus</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $colleges->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('collegeDirectory', (markers) => ({
        viewMode: 'grid',
        markers: markers || [],
        map: null,
        initMap() {
            if (this.map || !window.L) return;
            const container = document.getElementById('directory-leaflet-map');
            if (!container) return;

            this.map = L.map(container).setView([20.5937, 78.9629], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(this.map);

            const bounds = [];
            this.markers.forEach((c) => {
                const icon = L.divIcon({
                    className: 'eduverity-pin',
                    html: `<div style="width:14px;height:14px;border-radius:9999px;background:#0D9488;border:2px solid #ffffff;box-shadow:0 1px 4px rgba(15,41,74,0.45);"></div>`,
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
                meta.textContent = `${c.city || ''}${c.city ? ', ' : ''}${c.state} · ${c.institution_type}`;

                const fee = document.createElement('div');
                fee.className = 'font-semibold text-teal-700';
                fee.textContent = c.tuition;

                const link = document.createElement('a');
                link.href = c.url;
                link.className = 'inline-block mt-1 font-semibold text-slate-900 underline';
                link.textContent = 'View Campus Details →';

                popupEl.append(title, meta, fee, link);

                L.marker([c.latitude, c.longitude], { icon })
                    .addTo(this.map)
                    .bindPopup(popupEl);

                bounds.push([c.latitude, c.longitude]);
            });

            this.bounds = bounds;
            if (bounds.length > 0) {
                this.map.fitBounds(bounds, { padding: [36, 36], maxZoom: 12 });
            }
        },
        switchView(mode) {
            this.viewMode = mode;
            if (mode === 'map') {
                this.$nextTick(() => {
                    this.initMap();
                    if (this.map) {
                        setTimeout(() => {
                            this.map.invalidateSize();
                            if (this.bounds && this.bounds.length > 0) {
                                this.map.fitBounds(this.bounds, { padding: [36, 36], maxZoom: 12 });
                            }
                        }, 80);
                    }
                });
            }
        },
    }));
});
</script>
@endpush
