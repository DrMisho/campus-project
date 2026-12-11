<?php $__env->startSection('title', 'Edit ' . $college->name . ' — EduVerity Admin'); ?>
<?php $__env->startSection('page_title', 'Edit College'); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('colleges.show', $college->slug)); ?>" target="_blank" class="px-3.5 py-2 text-xs font-medium text-navy-900 border border-slate-300 hover:bg-slate-50 rounded-lg">
        Public Page &nearr;
    </a>
    <a href="<?php echo e(route('admin.colleges.index')); ?>" class="px-3.5 py-2 text-xs font-medium text-slate-700 border border-slate-300 hover:bg-slate-50 rounded-lg">
        &larr; Directory
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <form method="POST" action="<?php echo e(route('admin.colleges.update', $college)); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('admin.colleges._form', ['college' => $college], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>

    
    <?php $gallery = $college->getMedia('campus_gallery'); ?>
    <?php if($gallery->isNotEmpty()): ?>
        <section class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="text-base font-display font-bold text-navy-900 pb-4 border-b border-slate-100">Existing Campus Gallery Photos</h2>
            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border border-slate-200 rounded-lg overflow-hidden bg-slate-50">
                        <img src="<?php echo e($media->getUrl('thumb')); ?>" alt="Campus gallery item" class="w-full h-28 object-cover">
                        <div class="p-2 flex items-center justify-between text-xs">
                            <span class="truncate text-slate-600"><?php echo e($media->file_name); ?></span>
                            <form method="POST" action="<?php echo e(route('admin.colleges.media.destroy', [$college, $media])); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-700 font-semibold ml-2">Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/admin/colleges/edit.blade.php ENDPATH**/ ?>