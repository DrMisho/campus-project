<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console — EduVerity')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Dark Navy Admin Sidebar --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-navy-900 text-slate-200">
            <div class="h-16 px-6 flex items-center border-b border-navy-800">
                <a href="{{ route('admin.dashboard') }}">
                    <x-brand-logo :dark="true" size="sm" />
                </a>
            </div>

            <nav aria-label="Admin navigation" class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
                    <span>Dashboard Overview</span>
                </a>

                <a href="{{ route('admin.colleges.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.colleges.*') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <i data-lucide="building-2" class="w-4 h-4 shrink-0"></i>
                    <span>Colleges Directory</span>
                </a>

                <a href="{{ route('admin.colleges-import.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.colleges-import.*') ? 'bg-verity-600 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <i data-lucide="cloud-download" class="w-4 h-4 shrink-0"></i>
                    <span>Import from AICTE API</span>
                </a>

                <a href="{{ route('admin.students.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.students.*') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0"></i>
                    <span>Students</span>
                </a>

                <a href="{{ route('admin.assessments.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.assessments.*') ? 'bg-navy-800 text-white' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <i data-lucide="clipboard-check" class="w-4 h-4 shrink-0"></i>
                    <span>AI Assessments</span>
                </a>

                <div class="pt-4 mt-4 border-t border-navy-800">
                    <a href="{{ route('landing') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:bg-navy-800/60 hover:text-white transition-colors">
                        <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                        <span>View Public Site</span>
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-navy-800">
                <div class="mb-3 px-2">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-slate-200 hover:text-white bg-navy-800 hover:bg-navy-700 rounded-lg transition-colors">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Sidebar --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div class="fixed inset-0 bg-slate-900/60" @click="sidebarOpen = false"></div>
            <aside class="fixed inset-y-0 left-0 w-64 bg-navy-900 text-slate-200 flex flex-col">
                <div class="h-16 px-5 flex items-center justify-between border-b border-navy-800">
                    <x-brand-logo :dark="true" size="sm" />
                    <button type="button" @click="sidebarOpen = false" aria-label="Close sidebar" class="p-1.5 text-slate-300 hover:text-white">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <nav class="flex-1 px-3 py-5 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-white' : 'text-slate-300' }}">Dashboard Overview</a>
                    <a href="{{ route('admin.colleges.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.colleges.*') ? 'bg-navy-800 text-white' : 'text-slate-300' }}">Colleges Directory</a>
                    <a href="{{ route('admin.colleges-import.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.colleges-import.*') ? 'bg-verity-600 text-white' : 'text-slate-300' }}">Import from AICTE API</a>
                    <a href="{{ route('admin.students.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.students.*') ? 'bg-navy-800 text-white' : 'text-slate-300' }}">Students</a>
                    <a href="{{ route('admin.assessments.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.assessments.*') ? 'bg-navy-800 text-white' : 'text-slate-300' }}">AI Assessments</a>
                    <a href="{{ route('landing') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-300">View Public Site</a>
                </nav>
            </aside>
        </div>

        {{-- Main Content Area --}}
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" aria-label="Open menu" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-display font-bold text-navy-900 truncate">@yield('page_title', 'Admin Overview')</h1>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    @yield('header_actions')
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-600"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold mb-1">Please review the highlighted fields:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
