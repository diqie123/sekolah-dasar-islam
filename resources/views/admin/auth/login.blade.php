<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $schoolName = $siteSettings?->school_name ?: config('app.name', 'SD Islam');
    @endphp

    <title>Login Admin SD Islam {{ $schoolName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --sdi-green-900:#1E5631;
            --sdi-green-200:#A6D8A6;
            --sdi-gold:#D4AF37;
            --font-heading:'Poppins', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
            --font-body:'Nunito', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
        }
        body{ font-family: var(--font-body); }
        .font-heading{ font-family: var(--font-heading); }
    </style>

    @if (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @elseif (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<div class="min-h-screen flex items-center justify-center px-4 py-10 relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute inset-0" style="background: radial-gradient(1200px circle at 20% 15%, rgba(166,216,166,0.35), transparent 55%), radial-gradient(900px circle at 85% 80%, rgba(212,175,55,0.18), transparent 55%), rgba(248,250,252,1);"></div>
        <div class="absolute inset-0 opacity-[0.08]" style="background-image: repeating-linear-gradient(45deg, rgba(30,86,49,0.6) 0, rgba(30,86,49,0.6) 1px, transparent 1px, transparent 18px);"></div>
    </div>

    <div class="relative w-full max-w-md">
        <div class="rounded-3xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="p-7 sm:p-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <div class="h-12 w-12 rounded-2xl overflow-hidden border border-slate-200 bg-white flex items-center justify-center shrink-0">
                        @if($siteSettings?->school_logo)
                            <img src="{{ asset('storage/'.$siteSettings->school_logo) }}" alt="Logo Sekolah" class="h-full w-full object-contain p-2" onerror="this.classList.add('hidden')">
                        @else
                            <div class="h-12 w-12 rounded-2xl flex items-center justify-center bg-[color:var(--sdi-green-900)] text-white">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3l8 6v11a1 1 0 0 1-1 1h-5v-7H10v7H5a1 1 0 0 1-1-1V9l8-6z" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="leading-tight">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">{{ $schoolName }}</div>
                        <div class="text-xs font-semibold text-slate-500">Login Admin</div>
                    </div>
                </a>

                <h1 class="mt-6 font-heading text-3xl font-extrabold text-slate-900 leading-tight">
                    Login Admin SD Islam {{ $schoolName }}
                </h1>
                <p class="mt-2 text-sm font-semibold text-slate-600">
                    Masuk untuk mengelola konten website sekolah.
                </p>

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 grid gap-4">
                    @csrf

                    <div>
                        <label for="email" class="text-sm font-extrabold text-slate-700">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm outline-none focus:border-[color:var(--sdi-green-900)] focus:ring-2 focus:ring-[color:var(--sdi-green-200)]"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="text-sm font-extrabold text-slate-700">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm outline-none focus:border-[color:var(--sdi-green-900)] focus:ring-2 focus:ring-[color:var(--sdi-green-200)]"
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label for="remember_me" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                            <input
                                id="remember_me"
                                name="remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-[color:var(--sdi-green-900)] focus:ring-[color:var(--sdi-green-200)]"
                            />
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-extrabold text-[color:var(--sdi-green-900)] hover:underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <button
                        type="submit"
                        class="mt-2 inline-flex items-center justify-center w-full px-5 py-3 rounded-2xl bg-[color:var(--sdi-green-900)] text-white font-extrabold shadow-sm hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[color:var(--sdi-gold)] focus:ring-offset-2"
                    >
                        Masuk
                    </button>

                    <div class="text-center text-sm font-semibold text-slate-600">
                        Hanya akun admin yang bisa masuk.
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-4 text-center text-xs font-semibold text-slate-500">
            <a href="{{ route('home') }}" class="hover:underline">Kembali ke website</a>
        </div>
    </div>
</div>
</body>
</html>

