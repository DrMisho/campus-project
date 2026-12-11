<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Console — EduVerity'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-navy-900 text-slate-200">
            <div class="h-16 px-6 flex items-center border-b border-navy-800">
                <a href="<?php echo e(route('admin.dashboard')); ?>">
                    <?php if (isset($component)) { $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-logo','data' => ['dark' => true,'size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dark' => true,'size' => 'sm']); ?>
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
            </div>

            <nav aria-label="Admin navigation" class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                <a href="<?php echo e(route('admin.dashboard')); ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white'); ?>">
                    <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
                    <span>Dashboard Overview</span>
                </a>

                <a href="<?php echo e(route('admin.colleges.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e(request()->routeIs('admin.colleges.*') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white'); ?>">
                    <i data-lucide="building-2" class="w-4 h-4 shrink-0"></i>
                    <span>Colleges Directory</span>
                </a>

                <a href="<?php echo e(route('admin.colleges-import.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e(request()->routeIs('admin.colleges-import.*') ? 'bg-verity-600 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white'); ?>">
                    <i data-lucide="cloud-download" class="w-4 h-4 shrink-0"></i>
                    <span>Import from AICTE API</span>
                </a>

                <a href="<?php echo e(route('admin.students.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e(request()->routeIs('admin.students.*') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white'); ?>">
                    <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0"></i>
                    <span>Students</span>
                </a>

                <a href="<?php echo e(route('admin.assessments.index')); ?>"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors <?php echo e(request()->routeIs('admin.assessments.*') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white'); ?>">
                    <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
                    <span>AI Assessments</span>
                </a>

                <div class="pt-4 mt-4 border-t border-navy-800">
                    <a href="<?php echo e(route('landing')); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-navy-800/60 hover:text-white transition-colors">
                        <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                        <span>View Public Site</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-navy-800">
                <div class="mb-3 px-2">
                    <p class="text-sm font-semibold text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-xs text-slate-400 truncate"><?php echo e(auth()->user()->email); ?></p>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-slate-200 hover:text-white bg-navy-800 hover:bg-navy-700 rounded-lg transition-colors">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div class="fixed inset-0 bg-slate-900/60" @click="sidebarOpen = false"></div>
            <aside class="fixed inset-y-0 left-0 w-64 bg-navy-900 text-slate-200 flex flex-col">
                <div class="h-16 px-5 flex items-center justify-between border-b border-navy-800">
                    <?php if (isset($component)) { $__componentOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8741a05e11b0c77d19ec61b6b35b26b3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand-logo','data' => ['dark' => true,'size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dark' => true,'size' => 'sm']); ?>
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
                    <button type="button" @click="sidebarOpen = false" aria-label="Close sidebar" class="p-1.5 text-slate-300 hover:text-white">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <nav class="flex-1 px-3 py-5 space-y-1">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-white' : 'text-slate-300'); ?>">Dashboard Overview</a>
                    <a href="<?php echo e(route('admin.colleges.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('admin.colleges.*') ? 'bg-navy-800 text-white' : 'text-slate-300'); ?>">Colleges Directory</a>
                    <a href="<?php echo e(route('admin.colleges-import.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('admin.colleges-import.*') ? 'bg-verity-600 text-white' : 'text-slate-300'); ?>">Import from AICTE API</a>
                    <a href="<?php echo e(route('admin.students.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('admin.students.*') ? 'bg-navy-800 text-white' : 'text-slate-300'); ?>">Students</a>
                    <a href="<?php echo e(route('admin.assessments.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?php echo e(request()->routeIs('admin.assessments.*') ? 'bg-navy-800 text-white' : 'text-slate-300'); ?>">AI Assessments</a>
                    <a href="<?php echo e(route('landing')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300">View Public Site</a>
                </nav>
            </aside>
        </div>

        
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" aria-label="Open menu" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-display font-bold text-navy-900 truncate"><?php echo $__env->yieldContent('page_title', 'Admin Overview'); ?></h1>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <?php echo $__env->yieldContent('header_actions'); ?>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <?php if(session('status')): ?>
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-600"></i>
                        <span><?php echo e(session('status')); ?></span>
                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold mb-1">Please review the highlighted fields:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /app/applet/resources/views/layouts/admin.blade.php ENDPATH**/ ?>