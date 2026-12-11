<?php $__env->startSection('title', 'Colleges Directory — EduVerity Admin'); ?>
<?php $__env->startSection('page_title', 'Colleges Directory'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('admin.colleges-import.index')); ?>" class="px-3.5 py-2 text-xs font-semibold text-navy-900 border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors whitespace-nowrap">
        Import AICTE API
    </a>
    <a href="<?php echo e(route('admin.colleges.create')); ?>" class="px-3.5 py-2 text-xs font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg transition-colors whitespace-nowrap">
        + Add College
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ deleteUrl: null, deleteName: '' }">
    
    <form method="GET" action="<?php echo e(route('admin.colleges.index')); ?>" class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3.5">
            <div class="lg:col-span-2">
                <label for="admin-q" class="block text-xs font-medium text-slate-600 mb-1">Search</label>
                <input id="admin-q" type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Name, university, city..."
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
            </div>
            <div>
                <label for="admin-state" class="block text-xs font-medium text-slate-600 mb-1">State</label>
                <select id="admin-state" name="state" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All States</option>
                    <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($state); ?>" <?php if(request('state') === $state): echo 'selected'; endif; ?>><?php echo e($state); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="admin-source" class="block text-xs font-medium text-slate-600 mb-1">Data Source</label>
                <select id="admin-source" name="data_source" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All Sources</option>
                    <option value="manual" <?php if(request('data_source') === 'manual'): echo 'selected'; endif; ?>>Manual</option>
                    <option value="aicte_api" <?php if(request('data_source') === 'aicte_api'): echo 'selected'; endif; ?>>AICTE API</option>
                </select>
            </div>
            <div>
                <label for="admin-ver" class="block text-xs font-medium text-slate-600 mb-1">Verification</label>
                <select id="admin-ver" name="verification_status" class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600">
                    <option value="">Any Status</option>
                    <option value="audited" <?php if(request('verification_status') === 'audited'): echo 'selected'; endif; ?>>Audited</option>
                    <option value="pending_audit" <?php if(request('verification_status') === 'pending_audit'): echo 'selected'; endif; ?>>Pending Audit</option>
                    <option value="unverified" <?php if(request('verification_status') === 'unverified'): echo 'selected'; endif; ?>>Unverified</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-lg transition-colors">
                    Filter
                </button>
                <?php if(request()->hasAny(['q', 'state', 'institution_type', 'data_source', 'verification_status', 'is_active'])): ?>
                    <a href="<?php echo e(route('admin.colleges.index')); ?>" class="py-2 px-3 text-xs font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">College</th>
                        <th class="px-4 py-3.5 font-semibold">Location</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Fee Range</th>
                        <th class="px-4 py-3.5 font-semibold text-right">Avg LPA</th>
                        <th class="px-4 py-3.5 font-semibold">GeoTag</th>
                        <th class="px-4 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $colleges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <?php if($college->logoUrl()): ?>
                                        <img src="<?php echo e($college->logoUrl()); ?>" alt="<?php echo e($college->name); ?>" class="w-9 h-9 rounded-lg object-cover border border-slate-200 shrink-0">
                                    <?php else: ?>
                                        <div class="w-9 h-9 rounded-lg bg-navy-50 text-navy-900 font-display font-bold text-xs flex items-center justify-center shrink-0">
                                            <?php echo e(strtoupper(substr($college->name, 0, 2))); ?>

                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <a href="<?php echo e(route('admin.colleges.edit', $college)); ?>" class="font-semibold text-navy-900 hover:text-verity-600 block truncate max-w-xs">
                                            <?php echo e($college->name); ?>

                                        </a>
                                        <p class="text-xs text-slate-500">
                                            <?php echo e($college->institution_type); ?> &middot; <?php echo e($college->data_source === 'aicte_api' ? 'AICTE API' : 'Manual'); ?> &middot; <?php echo e($college->programs_count); ?> courses
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <span class="block font-medium"><?php echo e($college->state); ?></span>
                                <span class="text-slate-500"><?php echo e($college->city ?? $college->district ?? '—'); ?></span>
                            </td>
                            <td class="px-4 py-3.5 text-right text-xs font-medium text-navy-900 tabular-nums whitespace-nowrap">
                                <?php echo e($college->formattedTuitionRange()); ?>

                            </td>
                            <td class="px-4 py-3.5 text-right text-xs font-medium text-slate-700 tabular-nums">
                                <?php echo e($college->avg_placement_lpa ? '₹' . number_format((float) $college->avg_placement_lpa, 1) . 'L' : '—'); ?>

                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium">
                                <?php if($college->hasCoordinates()): ?>
                                    <span class="text-verity-700">Mapped</span>
                                <?php else: ?>
                                    <span class="text-amber-700">Needs GeoTag</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <span class="font-semibold <?php echo e($college->is_verified ? 'text-emerald-700' : 'text-slate-500'); ?>">
                                    <?php echo e($college->is_verified ? 'Verified' : 'Unverified'); ?>

                                </span>
                                <?php if(! $college->is_active): ?>
                                    <span class="block text-red-600">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2 text-xs font-semibold">
                                <a href="<?php echo e(route('colleges.show', $college->slug)); ?>" target="_blank" class="text-slate-500 hover:text-navy-900">View</a>
                                <a href="<?php echo e(route('admin.colleges.edit', $college)); ?>" class="text-verity-600 hover:text-verity-700">Edit</a>
                                <button
                                    type="button"
                                    @click="deleteUrl = '<?php echo e(route('admin.colleges.destroy', $college)); ?>'; deleteName = <?php echo \Illuminate\Support\Js::from($college->name)->toHtml() ?>"
                                    class="text-red-600 hover:text-red-700"
                                >
                                    Archive
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">
                                No colleges match your current filters.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if($colleges->hasPages()): ?>
            <div class="px-5 py-4 border-t border-slate-200">
                <?php echo e($colleges->links()); ?>

            </div>
        <?php endif; ?>
    </div>

    
    <div x-show="deleteUrl" x-cloak class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4" @keydown.escape.window="deleteUrl = null">
        <div class="bg-white border border-slate-200 rounded-xl max-w-md w-full p-6" @click.away="deleteUrl = null">
            <h2 class="text-lg font-display font-bold text-navy-900">Archive college?</h2>
            <p class="mt-2 text-sm text-slate-600">
                Are you sure you want to archive <strong x-text="deleteName"></strong>? This performs a safe soft-delete and hides it from the public directory.
            </p>
            <div class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="deleteUrl = null" class="px-4 py-2 text-xs font-semibold text-slate-700 border border-slate-300 rounded-lg">
                    Cancel
                </button>
                <form :action="deleteUrl" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg">
                        Confirm Archive
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/colleges/index.blade.php ENDPATH**/ ?>