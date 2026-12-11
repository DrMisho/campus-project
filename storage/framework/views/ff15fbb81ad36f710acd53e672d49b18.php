<?php $__env->startSection('title', 'Import from AICTE API — EduVerity Admin'); ?>
<?php $__env->startSection('page_title', 'Import from External Indian Colleges API (AICTE)'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('admin.colleges.index')); ?>" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Local Directory
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $fallbackStates = [
        ['name' => 'Karnataka', 'slug' => 'karnataka'],
        ['name' => 'Maharashtra', 'slug' => 'maharashtra'],
        ['name' => 'Tamil Nadu', 'slug' => 'tamil-nadu'],
        ['name' => 'Telangana', 'slug' => 'telangana'],
        ['name' => 'Delhi', 'slug' => 'delhi'],
        ['name' => 'Uttar Pradesh', 'slug' => 'uttar-pradesh'],
        ['name' => 'West Bengal', 'slug' => 'west-bengal'],
        ['name' => 'Gujarat', 'slug' => 'gujarat'],
        ['name' => 'Kerala', 'slug' => 'kerala'],
        ['name' => 'Rajasthan', 'slug' => 'rajasthan'],
    ];
    $stateOptions = !empty($states) ? $states : $fallbackStates;
?>

<div
    class="space-y-6"
    x-data="aicteImporter({
        searchUrl: <?php echo \Illuminate\Support\Js::from(route('admin.colleges-import.search'))->toHtml() ?>,
        importSelectedUrl: <?php echo \Illuminate\Support\Js::from(route('admin.colleges-import.selected'))->toHtml() ?>,
        importChunkUrl: <?php echo \Illuminate\Support\Js::from(route('admin.colleges-import.state-chunk'))->toHtml() ?>,
        csrf: <?php echo \Illuminate\Support\Js::from(csrf_token())->toHtml() ?>,
    })"
>
    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Total Local Colleges</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($stats['local_total'])); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Imported from AICTE API</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-verity-600 tabular-nums"><?php echo e(number_format($stats['aicte_imported'])); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Manual Curated Entries</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($stats['manual_entries'])); ?></p>
        </div>
    </div>

    <?php if($apiError): ?>
        <div class="rounded-xl bg-amber-50 border border-amber-200 px-5 py-4 text-sm text-amber-900">
            <p class="font-semibold">Upstream AICTE API Notice</p>
            <p class="mt-1 text-xs"><?php echo e($apiError); ?> Fallback state list is loaded below so you can retry whenever the upstream API is reachable.</p>
        </div>
    <?php endif; ?>

    
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-6 pt-5 border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6" role="tablist">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'search'"
                    @click="activeTab = 'search'"
                    :class="activeTab === 'search' ? 'border-verity-600 text-navy-900 font-semibold' : 'border-transparent text-slate-500 hover:text-navy-900'"
                    class="pb-3.5 text-sm border-b-2 transition-colors whitespace-nowrap"
                >
                    Search &amp; Selective Import
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'bulk'"
                    @click="activeTab = 'bulk'"
                    :class="activeTab === 'bulk' ? 'border-verity-600 text-navy-900 font-semibold' : 'border-transparent text-slate-500 hover:text-navy-900'"
                    class="pb-3.5 text-sm border-b-2 transition-colors whitespace-nowrap"
                >
                    Bulk State Chunked Import
                </button>
            </div>
            <p class="pb-3.5 text-xs text-slate-500">
                Source: <span class="font-mono">anburocky3/indian-colleges-data</span> &middot; Merge-Don't-Clobber Protected
            </p>
        </div>

        
        <div x-show="activeTab === 'search'" class="p-6 space-y-5">
            <form @submit.prevent="runSearch(1)" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-4">
                    <label for="import-search-state" class="block text-xs font-medium text-slate-700 mb-1.5">Indian State *</label>
                    <select id="import-search-state" x-model="searchState" required class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                        <option value="">Select state...</option>
                        <?php $__currentLoopData = $stateOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st['name']); ?>"><?php echo e($st['name']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label for="import-search-query" class="block text-xs font-medium text-slate-700 mb-1.5">Institution Keyword (min 3 characters) *</label>
                    <input id="import-search-query" type="text" x-model="searchQuery" minlength="3" required placeholder="e.g., Engineering, Technology, Institute..."
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" :disabled="searching" class="w-full py-2.5 px-4 bg-navy-900 hover:bg-navy-800 disabled:opacity-60 text-white text-xs font-semibold rounded-lg transition-colors">
                        <span x-text="searching ? 'Searching...' : 'Search API'"></span>
                    </button>
                </div>
            </form>

            <div x-show="searchError" x-cloak class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700" x-text="searchError"></div>
            <div x-show="importMessage" x-cloak class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800" x-text="importMessage"></div>

            <div x-show="results.length > 0" x-cloak class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-slate-600 tabular-nums">
                        Showing <strong x-text="results.length"></strong> of <strong x-text="totalResults"></strong> upstream institutions in <strong x-text="searchState"></strong>
                    </p>
                    <button
                        type="button"
                        @click="importSelected()"
                        :disabled="selectedIds.length === 0 || importingSelected"
                        class="px-4 py-2 bg-verity-600 hover:bg-verity-700 disabled:opacity-50 text-white text-xs font-semibold rounded-lg transition-colors"
                    >
                        <span x-text="importingSelected ? 'Importing with Courses...' : `Import Selected (${selectedIds.length})`"></span>
                    </button>
                </div>

                <div class="overflow-x-auto border border-slate-200 rounded-lg">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                            <tr>
                                <th class="px-4 py-3 w-10">
                                    <input type="checkbox" @change="toggleSelectAll($event.target.checked)" class="rounded border-slate-300 text-verity-600">
                                </th>
                                <th class="px-4 py-3 font-semibold">College Name</th>
                                <th class="px-4 py-3 font-semibold">University Affiliation</th>
                                <th class="px-4 py-3 font-semibold">District</th>
                                <th class="px-4 py-3 font-semibold text-right">Courses</th>
                                <th class="px-4 py-3 font-semibold text-right">Local Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="item in results" :key="item.id">
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3">
                                        <input type="checkbox" :value="item.id" x-model="selectedIds" class="rounded border-slate-300 text-verity-600">
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-navy-900" x-text="item.name"></p>
                                        <p class="text-[11px] font-mono text-slate-500" x-text="item.id"></p>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600" x-text="item.university || '—'"></td>
                                    <td class="px-4 py-3 text-xs text-slate-600" x-text="item.district || '—'"></td>
                                    <td class="px-4 py-3 text-right text-xs tabular-nums text-slate-700" x-text="item.programmes_count ?? '—'"></td>
                                    <td class="px-4 py-3 text-right text-xs font-semibold">
                                        <span x-show="item.already_imported" class="text-emerald-700">Already in DB</span>
                                        <span x-show="!item.already_imported" class="text-slate-500">Not Imported</span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div x-show="activeTab === 'bulk'" x-cloak class="p-6 space-y-5">
            <div class="max-w-xl space-y-4">
                <p class="text-sm text-slate-600 leading-relaxed">
                    Import an entire Indian state in safe batches of <strong>100 institutions per request</strong> so PHP memory and shared-hosting execution limits are never exceeded. Locally enriched fees, placements, and GeoTag pins are never overwritten.
                </p>

                <div>
                    <label for="bulk-state" class="block text-xs font-medium text-slate-700 mb-1.5">Select State to Sync</label>
                    <select id="bulk-state" x-model="bulkState" :disabled="bulkRunning" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                        <option value="">Choose Indian state...</option>
                        <?php $__currentLoopData = $stateOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($st['name']); ?>"><?php echo e($st['name']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" x-model="bulkSkipExisting" :disabled="bulkRunning" class="rounded border-slate-300 text-verity-600">
                    <span>Skip already imported colleges (recommended for faster sync)</span>
                </label>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="startBulkImport()"
                        :disabled="!bulkState || bulkRunning"
                        class="px-5 py-2.5 bg-verity-600 hover:bg-verity-700 disabled:opacity-50 text-white text-xs font-semibold rounded-lg transition-colors"
                    >
                        <span x-text="bulkRunning ? 'Importing Chunks...' : 'Start Chunked State Import'"></span>
                    </button>
                    <button
                        type="button"
                        x-show="bulkRunning"
                        @click="bulkStopRequested = true"
                        class="px-4 py-2.5 text-xs font-semibold text-red-700 border border-red-200 hover:bg-red-50 rounded-lg"
                    >
                        Pause After Current Batch
                    </button>
                </div>

                <div x-show="bulkError" x-cloak class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700" x-text="bulkError"></div>

                <div x-show="bulkTotal > 0 || bulkCompleted" x-cloak class="bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-navy-900" x-text="bulkCompleted ? `Completed import for ${bulkState}` : `Imported ${bulkOffset} / ${bulkTotal} colleges...`"></span>
                        <span class="font-semibold text-verity-600 tabular-nums" x-text="`${bulkPercent()}%`"></span>
                    </div>
                    <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                        <div class="h-full bg-verity-600 rounded-full transition-all" :style="`width: ${bulkPercent()}%`"></div>
                    </div>
                    <div class="grid grid-cols-4 gap-3 pt-2 text-xs tabular-nums">
                        <div><span class="text-slate-500 block">Created</span><strong class="text-emerald-700" x-text="bulkStats.created"></strong></div>
                        <div><span class="text-slate-500 block">Updated</span><strong class="text-navy-900" x-text="bulkStats.updated"></strong></div>
                        <div><span class="text-slate-500 block">Skipped</span><strong class="text-slate-600" x-text="bulkStats.skipped"></strong></div>
                        <div><span class="text-slate-500 block">Failed</span><strong class="text-red-600" x-text="bulkStats.failed"></strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('aicteImporter', (config) => ({
        activeTab: 'search',
        searchState: '',
        searchQuery: '',
        searching: false,
        searchError: '',
        importMessage: '',
        results: [],
        totalResults: 0,
        selectedIds: [],
        importingSelected: false,

        bulkState: '',
        bulkSkipExisting: true,
        bulkRunning: false,
        bulkStopRequested: false,
        bulkCompleted: false,
        bulkError: '',
        bulkOffset: 0,
        bulkTotal: 0,
        bulkStats: { created: 0, updated: 0, skipped: 0, failed: 0 },

        async runSearch(page = 1) {
            this.searching = true;
            this.searchError = '';
            this.importMessage = '';
            this.selectedIds = [];
            try {
                const params = new URLSearchParams({
                    state: this.searchState,
                    q: this.searchQuery,
                    page: String(page),
                });
                const res = await fetch(`${config.searchUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Search failed.');
                }
                this.results = json.data.results || [];
                this.totalResults = json.data.total || this.results.length;
                if (this.results.length === 0) {
                    this.searchError = 'No institutions found matching that query in the selected state.';
                }
            } catch (err) {
                this.searchError = err.message || 'Unable to query AICTE API.';
                this.results = [];
            } finally {
                this.searching = false;
            }
        },

        toggleSelectAll(checked) {
            this.selectedIds = checked ? this.results.map((r) => r.id) : [];
        },

        async importSelected() {
            if (this.selectedIds.length === 0) return;
            this.importingSelected = true;
            this.searchError = '';
            this.importMessage = '';
            try {
                const items = this.results.filter((r) => this.selectedIds.includes(r.id));
                const res = await fetch(config.importSelectedUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrf,
                    },
                    body: JSON.stringify({
                        state: this.searchState,
                        aicte_ids: this.selectedIds,
                        items,
                    }),
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Import failed.');
                }
                this.importMessage = json.message;
                this.results = this.results.map((r) =>
                    this.selectedIds.includes(r.id) ? { ...r, already_imported: true } : r
                );
                this.selectedIds = [];
            } catch (err) {
                this.searchError = err.message || 'Import failed.';
            } finally {
                this.importingSelected = false;
            }
        },

        bulkPercent() {
            if (this.bulkTotal <= 0) return this.bulkCompleted ? 100 : 0;
            return Math.min(100, Math.round((this.bulkOffset / this.bulkTotal) * 100));
        },

        async startBulkImport() {
            if (!this.bulkState) return;
            this.bulkRunning = true;
            this.bulkStopRequested = false;
            this.bulkCompleted = false;
            this.bulkError = '';
            this.bulkOffset = 0;
            this.bulkTotal = 0;
            this.bulkStats = { created: 0, updated: 0, skipped: 0, failed: 0 };

            try {
                while (!this.bulkCompleted && !this.bulkStopRequested) {
                    const res = await fetch(config.importChunkUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': config.csrf,
                        },
                        body: JSON.stringify({
                            state: this.bulkState,
                            offset: this.bulkOffset,
                            chunk_size: 100,
                            skip_existing: this.bulkSkipExisting,
                        }),
                    });
                    const json = await res.json();
                    if (!res.ok || !json.success) {
                        throw new Error(json.message || 'Chunked import failed.');
                    }

                    const d = json.data;
                    this.bulkTotal = d.total;
                    this.bulkOffset = d.next_offset;
                    this.bulkCompleted = Boolean(d.completed);
                    this.bulkStats.created += d.created || 0;
                    this.bulkStats.updated += d.updated || 0;
                    this.bulkStats.skipped += d.skipped || 0;
                    this.bulkStats.failed += d.failed || 0;
                }
            } catch (err) {
                this.bulkError = err.message || 'Batch import interrupted.';
            } finally {
                this.bulkRunning = false;
            }
        },
    }));
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/colleges/import.blade.php ENDPATH**/ ?>