<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'EduVerity — Unbiased Indian College Discovery'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Commission-free Indian college discovery with verified tuition transparency, adaptive guidance, and interactive campus GeoTag mapping.'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800">
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-8">
                <a href="<?php echo e(route('landing')); ?>" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-verity-600 rounded-md">
                    <?php if (isset($component)) { $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-logo','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $attributes = $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $component = $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
                </a>

                <nav aria-label="Primary" class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                    <a href="<?php echo e(route('landing')); ?>#how-it-works" class="hover:text-navy-900 transition-colors whitespace-nowrap shrink-0">How It Works</a>
                    <a href="<?php echo e(route('colleges.index')); ?>" class="hover:text-navy-900 transition-colors whitespace-nowrap shrink-0 <?php echo e(request()->routeIs('colleges.*') ? 'text-navy-900 font-semibold' : ''); ?>">Explore Colleges</a>
                    <a href="<?php echo e(route('landing')); ?>#why-unbiased" class="hover:text-navy-900 transition-colors whitespace-nowrap shrink-0">Why Unbiased</a>
                    <a href="<?php echo e(route('landing')); ?>#for-students" class="hover:text-navy-900 transition-colors whitespace-nowrap shrink-0">For Students</a>
                </nav>

                <div class="hidden md:flex items-center gap-3 shrink-0">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="px-4 py-2 text-sm font-semibold text-white bg-navy-900 hover:bg-navy-800 rounded-lg transition-colors whitespace-nowrap shrink-0">
                                Admin Console
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('student.dashboard')); ?>" class="px-4 py-2 text-sm font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg transition-colors whitespace-nowrap shrink-0">
                                Student Portal
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-3.5 py-2 text-sm font-medium text-slate-700 hover:text-navy-900 transition-colors whitespace-nowrap shrink-0">
                            Log In
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="px-4 py-2 text-sm font-semibold text-white bg-verity-600 hover:bg-verity-700 rounded-lg transition-colors whitespace-nowrap shrink-0">
                            Start Free Profile
                        </a>
                    <?php endif; ?>
                </div>

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen"
                    aria-label="Toggle navigation menu"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-navy-900 hover:bg-slate-100"
                >
                    <i data-lucide="menu" class="w-5 h-5" x-show="!mobileOpen"></i>
                    <i data-lucide="x" class="w-5 h-5" x-show="mobileOpen" x-cloak></i>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3">
            <a href="<?php echo e(route('landing')); ?>#how-it-works" @click="mobileOpen = false" class="block py-2 text-sm font-medium text-slate-700">How It Works</a>
            <a href="<?php echo e(route('colleges.index')); ?>" class="block py-2 text-sm font-medium text-slate-700">Explore Colleges</a>
            <a href="<?php echo e(route('landing')); ?>#why-unbiased" @click="mobileOpen = false" class="block py-2 text-sm font-medium text-slate-700">Why Unbiased</a>
            <a href="<?php echo e(route('landing')); ?>#for-students" @click="mobileOpen = false" class="block py-2 text-sm font-medium text-slate-700">For Students</a>
            <div class="pt-3 border-t border-slate-200 flex items-center gap-3">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard')); ?>" class="w-full text-center px-4 py-2.5 text-sm font-semibold text-white bg-verity-600 rounded-lg">
                        Open Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-navy-900 border border-slate-300 rounded-lg">Log In</a>
                    <a href="<?php echo e(route('register')); ?>" class="flex-1 text-center px-4 py-2.5 text-sm font-semibold text-white bg-verity-600 rounded-lg">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-navy-900 text-slate-300 border-t border-navy-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2 space-y-4">
                    <?php if (isset($component)) { $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-logo','data' => ['dark' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dark' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $attributes = $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3)): ?>
<?php $component = $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3; ?>
<?php unset($__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3); ?>
<?php endif; ?>
                    <p class="text-sm text-slate-400 max-w-md leading-relaxed">
                        Unbiased, student-first college discovery for India. Transparent fee structures, verified campus locations, and zero commission-driven lead selling.
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white mb-3">Platform</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?php echo e(route('colleges.index')); ?>" class="hover:text-white transition-colors">College Directory</a></li>
                        <li><a href="<?php echo e(route('landing')); ?>#why-unbiased" class="hover:text-white transition-colors">Why Unbiased</a></li>
                        <li><a href="<?php echo e(route('landing')); ?>#how-it-works" class="hover:text-white transition-colors">How It Works</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white mb-3">Access</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="<?php echo e(route('login')); ?>" class="hover:text-white transition-colors">Student & Admin Login</a></li>
                        <li><a href="<?php echo e(route('register')); ?>" class="hover:text-white transition-colors">Create Student Account</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-navy-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; <?php echo e(date('Y')); ?> EduVerity. Built for Indian students with zero paid rankings.</p>
                <p>OpenStreetMap GeoTagging &middot; AICTE Public Registry Ready</p>
            </div>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /app/applet/resources/views/layouts/public.blade.php ENDPATH**/ ?>