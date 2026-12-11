<?php $__env->startSection('title', 'Add New College — EduVerity Admin'); ?>
<?php $__env->startSection('page_title', 'Add New College'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('admin.colleges.index')); ?>" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Back to Directory
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('admin.colleges.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo $__env->make('admin.colleges._form', ['college' => new \App\Models\College()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/colleges/create.blade.php ENDPATH**/ ?>