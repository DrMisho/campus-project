<?php $__env->startSection('title', 'Log In — EduVerity'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-display font-bold text-navy-900">Sign in to EduVerity</h1>
            <p class="mt-1.5 text-sm text-slate-600">Access your student profile, college matches, or admin directory.</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login.store')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?php echo e(old('email')); ?>"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="you@example.in"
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
                    autocomplete="current-password"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-verity-600 focus:ring-verity-600"
                >
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-verity-600 focus:ring-verity-600">
                    <span>Keep me signed in</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold rounded-lg transition-colors">
                Log In
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-200 text-center text-sm text-slate-600">
            New to EduVerity?
            <a href="<?php echo e(route('register')); ?>" class="font-semibold text-verity-600 hover:text-verity-700">Create a free student account</a>
        </div>

        <?php if(app()->isLocal()): ?>
            <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <p class="font-semibold text-slate-700">Local Demo Accounts</p>
                <p>Student: <span class="font-mono">student@eduverity.in</span> / <span class="font-mono">Password@123</span></p>
                <p>Admin: <span class="font-mono">admin@eduverity.in</span> / <span class="font-mono">Password@123</span></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/applet/resources/views/auth/login.blade.php ENDPATH**/ ?>