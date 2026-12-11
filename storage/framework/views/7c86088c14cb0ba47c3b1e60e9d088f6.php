<?php $__env->startSection('title', 'Create Student Account — EduVerity'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-display font-bold text-navy-900">Create your student account</h1>
            <p class="mt-1.5 text-sm text-slate-600">100% free and spam-free. We never sell your phone number to colleges.</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-0.5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register.store')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="<?php echo e(old('name')); ?>"
                    required
                    autofocus
                    placeholder="e.g., Rohan Deshmukh"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?php echo e(old('email')); ?>"
                    required
                    placeholder="rohan@example.in"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">Phone Number <span class="text-slate-400 font-normal">(Optional — never shared)</span></label>
                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    value="<?php echo e(old('phone')); ?>"
                    placeholder="+91 98XXXXXXXX"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Confirm Password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-verity-600 hover:bg-verity-700 text-white text-sm font-semibold rounded-lg transition-colors">
                Create Free Account
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-200 text-center text-sm text-slate-600">
            Already have an account?
            <a href="<?php echo e(route('login')); ?>" class="font-semibold text-navy-900 hover:text-verity-600">Sign in</a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/auth/register.blade.php ENDPATH**/ ?>