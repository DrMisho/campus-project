<?php $__env->startSection('title', $college->name . ' — EduVerity Admin'); ?>
<?php $__env->startSection('page_title', $college->name); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('admin.colleges.edit', $college)); ?>" class="px-3.5 py-2 text-xs font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg">
        Edit College
    </a>
    <a href="<?php echo e(route('admin.colleges.index')); ?>" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Directory
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white border border-slate-200 rounded-xl p-6 space-y-6">
    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm">
        <div>
            <dt class="text-xs text-slate-500">Location</dt>
            <dd class="mt-1 font-semibold text-navy-900"><?php echo e($college->city ?? $college->district); ?>, <?php echo e($college->state); ?></dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500">Institution Type</dt>
            <dd class="mt-1 font-semibold text-navy-900"><?php echo e($college->institution_type); ?></dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500">Tuition Range</dt>
            <dd class="mt-1 font-semibold text-navy-900 tabular-nums"><?php echo e($college->formattedTuitionRange()); ?></dd>
        </div>
        <div>
            <dt class="text-xs text-slate-500">Data Source</dt>
            <dd class="mt-1 font-semibold text-navy-900"><?php echo e($college->data_source === 'aicte_api' ? 'AICTE API (' . $college->external_aicte_id . ')' : 'Manual'); ?></dd>
        </div>
    </dl>

    <?php if($college->description): ?>
        <div class="pt-5 border-t border-slate-100">
            <h2 class="text-xs font-semibold text-slate-500 mb-2">Description</h2>
            <p class="text-sm text-slate-700 leading-relaxed"><?php echo e($college->description); ?></p>
        </div>
    <?php endif; ?>

    <div class="pt-5 border-t border-slate-100">
        <h2 class="text-sm font-display font-bold text-navy-900 mb-3">Programs (<?php echo e($college->programs->count()); ?>)</h2>
        <ul class="divide-y divide-slate-100 text-sm">
            <?php $__empty_1 = true; $__currentLoopData = $college->programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="py-2.5 flex items-center justify-between">
                    <span class="font-medium text-navy-900"><?php echo e($program->name); ?></span>
                    <span class="text-xs text-slate-500"><?php echo e($program->level); ?> &middot; Intake <?php echo e($program->intake_capacity ?? '—'); ?></span>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="py-2 text-slate-500 text-xs">No programs recorded.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/colleges/show.blade.php ENDPATH**/ ?>