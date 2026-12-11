<?php $__env->startSection('title', $student->name . ' — Student Profile'); ?>
<?php $__env->startSection('page_title', 'Student Profile: ' . $student->name); ?>

<?php $__env->startSection('header_actions'); ?>
    <form method="POST" action="<?php echo e(route('admin.students.toggle-status', $student)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <button type="submit" class="px-3.5 py-2 text-xs font-semibold rounded-lg border <?php echo e($student->is_active ? 'text-red-700 border-red-200 hover:bg-red-50' : 'text-emerald-700 border-emerald-200 hover:bg-emerald-50'); ?>">
            <?php echo e($student->is_active ? 'Deactivate Account' : 'Reactivate Account'); ?>

        </button>
    </form>
    <a href="<?php echo e(route('admin.students.index')); ?>" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; All Students
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $profile = $student->studentProfile; ?>
<div class="space-y-6">
    <section class="bg-white border border-slate-200 rounded-xl p-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm">
            <div>
                <dt class="text-xs text-slate-500">Email &amp; Phone</dt>
                <dd class="mt-1 font-semibold text-navy-900"><?php echo e($student->email); ?></dd>
                <dd class="text-xs text-slate-500"><?php echo e($student->phone ?: 'No phone provided'); ?></dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Education &amp; Stream</dt>
                <dd class="mt-1 font-semibold text-navy-900"><?php echo e($profile?->academic_stream ?: '—'); ?></dd>
                <dd class="text-xs text-slate-500"><?php echo e($profile?->current_education_level ?: '—'); ?> <?php echo e($profile?->academic_percentage ? '· ' . $profile->academic_percentage . '%' : ''); ?></dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Annual Budget (INR)</dt>
                <dd class="mt-1 font-semibold text-navy-900 tabular-nums">
                    <?php echo e($profile?->annual_budget_min_inr ? '₹' . number_format($profile->annual_budget_min_inr) : '₹0'); ?> –
                    <?php echo e($profile?->annual_budget_max_inr ? '₹' . number_format($profile->annual_budget_max_inr) : 'Not set'); ?>

                </dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Home Location &amp; Tier</dt>
                <dd class="mt-1 font-semibold text-navy-900"><?php echo e($profile?->home_city ? $profile->home_city . ', ' . $profile->home_state : 'Not pinned'); ?></dd>
                <dd class="text-xs text-slate-500">Tier: <?php echo e(ucfirst($student->access_tier)); ?> &middot; <?php echo e($student->is_active ? 'Active' : 'Inactive'); ?></dd>
            </div>
        </dl>
    </section>

    <section class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-display font-bold text-navy-900">Assessment History (<?php echo e($student->assessmentSessions->count()); ?>)</h2>
        </div>
        <?php if($student->assessmentSessions->isEmpty()): ?>
            <div class="p-6 text-sm text-slate-500">This student has not started an AI assessment session yet.</div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs text-slate-600">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Session Date</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Top Recommendation</th>
                            <th class="px-6 py-3 font-semibold text-right">Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $student->assessmentSessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $top = $session->recommendations->first(); ?>
                            <tr>
                                <td class="px-6 py-3 text-xs text-slate-600 tabular-nums"><?php echo e($session->created_at->format('d M Y, H:i')); ?></td>
                                <td class="px-4 py-3 text-xs capitalize"><?php echo e(str_replace('_', ' ', $session->status)); ?></td>
                                <td class="px-4 py-3 text-navy-900 font-medium"><?php echo e($top?->college?->name ?? '—'); ?></td>
                                <td class="px-6 py-3 text-right font-semibold text-verity-600 tabular-nums"><?php echo e($top ? number_format((float) $top->overall_match_score, 0) . '%' : '—'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/students/show.blade.php ENDPATH**/ ?>