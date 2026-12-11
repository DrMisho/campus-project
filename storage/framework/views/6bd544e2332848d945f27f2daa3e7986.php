<?php $__env->startSection('title', 'AI Assessments Analytics — EduVerity Admin'); ?>
<?php $__env->startSection('page_title', 'AI Assessment Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Total Sessions</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($metrics['total_sessions'])); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Completed</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-verity-600 tabular-nums"><?php echo e(number_format($metrics['completed_count'])); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">In Progress</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e(number_format($metrics['in_progress_count'])); ?></p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-xs text-slate-500">Completion Rate</p>
            <p class="mt-1.5 text-2xl font-display font-bold text-navy-900 tabular-nums"><?php echo e($metrics['completion_rate']); ?>%</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-display font-bold text-navy-900">Assessment Sessions</h2>
            <form method="GET" action="<?php echo e(route('admin.assessments.index')); ?>" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs focus:border-verity-600 focus:ring-verity-600">
                    <option value="">All Statuses</option>
                    <option value="completed" <?php if(request('status') === 'completed'): echo 'selected'; endif; ?>>Completed</option>
                    <option value="in_progress" <?php if(request('status') === 'in_progress'): echo 'selected'; endif; ?>>In Progress</option>
                    <option value="abandoned" <?php if(request('status') === 'abandoned'): echo 'selected'; endif; ?>>Abandoned</option>
                </select>
            </form>
        </div>

        <?php if($sessions->isEmpty()): ?>
            <div class="p-8 text-center text-sm text-slate-500">
                No assessment sessions recorded yet. Sessions will populate here once the Adaptive AI Assessment Engine is connected in the final step.
            </div>
        <?php else: ?>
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
                        <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $top = $session->recommendations->first(); ?>
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3 font-medium text-navy-900"><?php echo e($session->user?->name ?? 'Unknown'); ?></td>
                                <td class="px-4 py-3 text-xs capitalize"><?php echo e(str_replace('_', ' ', $session->status)); ?></td>
                                <td class="px-4 py-3 text-xs tabular-nums"><?php echo e($session->questions_count); ?> / <?php echo e($session->target_questions_count); ?></td>
                                <td class="px-4 py-3 text-xs font-mono text-slate-600"><?php echo e($session->ai_model_used ?? '—'); ?></td>
                                <td class="px-4 py-3 text-xs text-slate-700"><?php echo e($top?->college?->name ?? '—'); ?></td>
                                <td class="px-6 py-3 text-right text-xs text-slate-500 tabular-nums"><?php echo e($session->created_at->format('d M Y')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php if($sessions->hasPages()): ?>
                <div class="px-6 py-4 border-t border-slate-200"><?php echo e($sessions->links()); ?></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/assessments/index.blade.php ENDPATH**/ ?>