<?php $__env->startSection('title', 'Admin Overview — EduVerity'); ?>
<?php $__env->startSection('page_title', 'Dashboard Overview'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('admin.colleges-import.index')); ?>" class="px-3.5 py-2 text-xs font-semibold text-navy-900 border border-slate-300 hover:bg-slate-50 rounded-lg transition-colors whitespace-nowrap">
        Import AICTE Data
    </a>
    <a href="<?php echo e(route('admin.colleges.create')); ?>" class="px-3.5 py-2 text-xs font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg transition-colors whitespace-nowrap">
        + Add College
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-medium text-slate-500">Total Colleges</p>
            <p class="mt-2 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($kpis['total_colleges'])); ?></p>
            <p class="mt-1.5 text-xs text-slate-500 tabular-nums">
                <?php echo e(number_format($kpis['aicte_colleges'])); ?> AICTE &middot; <?php echo e(number_format($kpis['manual_colleges'])); ?> Manual
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-medium text-slate-500">GeoTagged Campuses</p>
            <p class="mt-2 text-2xl font-display font-bold text-verity-600 tabular-nums"><?php echo e(number_format($kpis['geotagged_colleges'])); ?></p>
            <p class="mt-1.5 text-xs text-slate-500 tabular-nums">
                <?php echo e($kpis['geotagged_percent']); ?>% mapped on Leaflet
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-medium text-slate-500">Registered Students</p>
            <p class="mt-2 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($kpis['total_students'])); ?></p>
            <p class="mt-1.5 text-xs text-slate-500 tabular-nums">
                <?php echo e(number_format($kpis['verified_colleges'])); ?> verified colleges available
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs font-medium text-slate-500">AI Assessments</p>
            <p class="mt-2 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($kpis['completed_assessments'])); ?></p>
            <p class="mt-1.5 text-xs text-slate-500 tabular-nums">
                <?php echo e(number_format($kpis['in_progress_assessments'])); ?> currently in progress
            </p>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <section class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h2 class="text-base font-display font-bold text-navy-900">Top States by Indexed Colleges</h2>
                <a href="<?php echo e(route('admin.colleges.index')); ?>" class="text-xs font-semibold text-verity-600 hover:underline">Manage all</a>
            </div>
            <div class="mt-4 space-y-3.5">
                <?php $maxStateCount = max(1, (int) ($topStates->max('colleges_count') ?? 1)); ?>
                <?php $__empty_1 = true; $__currentLoopData = $topStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-800"><?php echo e($row->state); ?></span>
                            <span class="font-semibold text-navy-900 tabular-nums"><?php echo e(number_format($row->colleges_count)); ?></span>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-navy-900 rounded-full" style="width: <?php echo e(round(($row->colleges_count / $maxStateCount) * 100)); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-slate-500">No colleges indexed yet.</p>
                <?php endif; ?>
            </div>
        </section>

        
        <section class="lg:col-span-7 bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-display font-bold text-navy-900">Recent Students</h2>
                <a href="<?php echo e(route('admin.students.index')); ?>" class="text-xs font-semibold text-verity-600 hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Student</th>
                            <th class="px-4 py-3 font-semibold">Stream &amp; City</th>
                            <th class="px-4 py-3 font-semibold text-right">Assessments</th>
                            <th class="px-6 py-3 font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $recentStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3">
                                    <a href="<?php echo e(route('admin.students.show', $student)); ?>" class="font-semibold text-navy-900 hover:text-verity-600"><?php echo e($student->name); ?></a>
                                    <p class="text-xs text-slate-500"><?php echo e($student->email); ?></p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    <?php echo e($student->studentProfile?->academic_stream ?? '—'); ?>

                                    <?php if($student->studentProfile?->home_city): ?>
                                        &middot; <?php echo e($student->studentProfile->home_city); ?>

                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums text-slate-700"><?php echo e($student->assessment_sessions_count); ?></td>
                                <td class="px-6 py-3 text-right text-xs font-semibold <?php echo e($student->is_active ? 'text-emerald-700' : 'text-red-700'); ?>">
                                    <?php echo e($student->is_active ? 'Active' : 'Inactive'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-sm text-slate-500">No students registered yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    
    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-display font-bold text-navy-900">Recent AI Assessments</h2>
            <a href="<?php echo e(route('admin.assessments.index')); ?>" class="text-xs font-semibold text-verity-600 hover:underline">View analytics</a>
        </div>
        <?php if($recentAssessments->isEmpty()): ?>
            <div class="p-6 text-sm text-slate-500">No assessment sessions have been started yet. Once the AI engine is connected in the final step, completed diagnostics will appear here.</div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Student</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Progress</th>
                            <th class="px-6 py-3 font-semibold text-right">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $recentAssessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-6 py-3 font-medium text-navy-900"><?php echo e($session->user?->name ?? 'Unknown'); ?></td>
                                <td class="px-4 py-3 text-xs capitalize text-slate-700"><?php echo e(str_replace('_', ' ', $session->status)); ?></td>
                                <td class="px-4 py-3 text-xs tabular-nums text-slate-600">Step <?php echo e($session->current_step); ?> / <?php echo e($session->target_questions_count); ?></td>
                                <td class="px-6 py-3 text-right text-xs text-slate-500 tabular-nums"><?php echo e($session->created_at->format('d M Y')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>