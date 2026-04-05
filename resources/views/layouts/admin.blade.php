<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? ($pageTitle ?? 'Admin').' - '.($siteSettings?->school_name ?: config('app.name', 'SD Islam')) }}</title>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @elseif (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
@php
    $adminUser = auth()->user();
    $initials = $adminUser?->name
        ? collect(preg_split('/\s+/', trim($adminUser->name)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('')
        : 'A';
@endphp

<div class="min-h-screen flex">
    <div id="adminSidebarOverlay" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden" onclick="document.getElementById('adminSidebar').classList.add('-translate-x-full'); this.classList.add('hidden')"></div>

    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full lg:translate-x-0 lg:static lg:flex shrink-0 bg-[#1E5631] text-white transition-transform duration-200 ease-out">
        <div class="w-full flex flex-col">
            <div class="p-6">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <div class="text-lg font-extrabold tracking-tight">{{ $siteSettings?->school_name ?: config('app.name', 'SD Islam') }}</div>
                    <div class="text-sm font-semibold text-white/70">Dashboard Admin</div>
                </a>
            </div>

            <div class="px-4 pb-6">
                @include('admin.components.sidebar')
            </div>

            <div class="mt-auto p-6">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-full px-4 py-2 rounded-xl bg-white text-[#1E5631] text-sm font-extrabold hover:bg-[#A6D8A6]">
                    Lihat Website
                </a>
            </div>
        </div>
    </aside>

    <div class="flex-1 min-w-0">
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" class="lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 hover:bg-slate-50" aria-label="Buka menu" onclick="document.getElementById('adminSidebar').classList.remove('-translate-x-full'); document.getElementById('adminSidebarOverlay').classList.remove('hidden')">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <div class="text-sm font-extrabold text-slate-900 truncate">{{ $pageTitle ?? 'Dashboard' }}</div>
                        <div class="text-xs font-semibold text-slate-500 truncate">{{ $adminUser?->email }}</div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-3">
                        <div class="h-9 w-9 rounded-full bg-[#1E5631] text-white flex items-center justify-center text-sm font-extrabold">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-extrabold text-slate-900 truncate">{{ $adminUser?->name }}</div>
                            <div class="text-xs font-semibold text-slate-500 truncate">{{ $adminUser?->role === 'admin' ? 'Administrator' : 'User' }}</div>
                        </div>
                    </div>

                    <form method="post" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#1E5631] text-white text-sm font-extrabold hover:brightness-95">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700">
                    {{ session('status') }}
                </div>
            @endif

            @yield('page')
        </main>
    </div>
</div>
</body>
</html>
