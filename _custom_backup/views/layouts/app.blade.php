<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'SD Islam Al Azhar') }}</title>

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
        h1,h2,h3,h4,.font-heading{ font-family: var(--font-heading); }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800">
<div class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl flex items-center justify-center bg-[color:var(--sdi-green-900)] text-white shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3l8 6v11a1 1 0 0 1-1 1h-5v-7H10v7H5a1 1 0 0 1-1-1V9l8-6z" stroke="currentColor" stroke-width="1.5" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">{{ config('app.name', 'SD Islam Al Azhar') }}</div>
                        <div class="text-xs text-slate-500">Sekolah Dasar Islam</div>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Home</a>
                    <a href="{{ route('profil') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Tentang</a>
                    <a href="{{ route('program') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Program</a>
                    <a href="{{ route('guru') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Guru</a>
                    <a href="{{ route('galeri') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Galeri</a>
                    <a href="{{ route('berita') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Berita</a>
                    <a href="{{ route('kontak') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Kontak</a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('kontak') }}#pendaftaran" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[color:var(--sdi-gold)] text-slate-900 font-extrabold shadow-sm hover:brightness-95">
                        Pendaftaran
                    </a>

                    <button type="button" class="lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 hover:bg-slate-50" aria-label="Buka menu" onclick="document.getElementById('sdiMobileNav').classList.toggle('hidden')">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="sdiMobileNav" class="lg:hidden hidden pb-4">
                <div class="grid gap-1 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Home</a>
                    <a href="{{ route('profil') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Tentang</a>
                    <a href="{{ route('program') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Program</a>
                    <a href="{{ route('guru') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Guru</a>
                    <a href="{{ route('galeri') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Galeri</a>
                    <a href="{{ route('berita') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Berita</a>
                    <a href="{{ route('kontak') }}" class="px-3 py-2 rounded-lg hover:bg-slate-50">Kontak</a>
                    <a href="{{ route('kontak') }}#pendaftaran" class="mt-1 inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[color:var(--sdi-gold)] text-slate-900 font-extrabold shadow-sm hover:brightness-95">
                        Pendaftaran
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="bg-[color:var(--sdi-green-900)] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid gap-10 md:grid-cols-4">
                <div class="space-y-3">
                    <div class="font-heading text-xl font-extrabold">{{ config('app.name', 'SD Islam Al Azhar') }}</div>
                    <p class="text-white/80 text-sm leading-relaxed">
                        Mencetak Generasi Qur'ani yang Berakhlakul Karimah melalui pendidikan yang hangat, disiplin, dan berorientasi karakter.
                    </p>
                    <div class="inline-flex items-center gap-2 rounded-2xl bg-white/10 px-4 py-2 text-sm font-semibold">
                        <span class="h-2 w-2 rounded-full bg-[color:var(--sdi-gold)]"></span>
                        <span>Akhlak • Ilmu • Qur'an</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="font-heading font-extrabold">Alamat</div>
                    <p class="text-white/80 text-sm leading-relaxed">
                        Jl. Pendidikan Islami No. 1<br>
                        Kecamatan Amanah, Kota Sejahtera<br>
                        Kode Pos 12345
                    </p>
                    <div class="text-white/80 text-sm">
                        Senin–Jumat: 07.00–15.00
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="font-heading font-extrabold">Link Cepat</div>
                    <div class="grid gap-2 text-sm font-semibold">
                        <a class="text-white/85 hover:text-white" href="{{ route('program') }}">Program Pendidikan</a>
                        <a class="text-white/85 hover:text-white" href="{{ route('guru') }}">Guru & Staf</a>
                        <a class="text-white/85 hover:text-white" href="{{ route('berita') }}">Berita & Pengumuman</a>
                        <a class="text-white/85 hover:text-white" href="{{ route('galeri') }}">Galeri</a>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="font-heading font-extrabold">Kontak</div>
                    <div class="grid gap-2 text-sm">
                        <a class="text-white/85 hover:text-white font-semibold" href="tel:+6281200000000">+62 812-0000-0000</a>
                        <a class="text-white/85 hover:text-white font-semibold" href="mailto:info@sdislam.sch.id">info@sdislam.sch.id</a>
                        <div class="flex items-center gap-3 pt-2">
                            <a class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center" href="#" aria-label="Instagram">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M17.5 6.5h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </a>
                            <a class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center" href="#" aria-label="YouTube">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20 12c0-2.5-.3-4.1-.6-5-.3-.9-1-1.6-1.9-1.9C16.6 4.8 14.9 4.5 12 4.5s-4.6.3-5.5.6c-.9.3-1.6 1-1.9 1.9C4.3 7.9 4 9.5 4 12s.3 4.1.6 5c.3.9 1 1.6 1.9 1.9.9.3 2.6.6 5.5.6s4.6-.3 5.5-.6c.9-.3 1.6-1 1.9-1.9.3-.9.6-2.5.6-5z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M11 10l4 2-4 2v-4z" fill="currentColor"/>
                                </svg>
                            </a>
                            <a class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center" href="#" aria-label="Facebook">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M14 8h2V5h-2a4 4 0 0 0-4 4v3H8v3h2v6h3v-6h3l1-3h-4V9a1 1 0 0 1 1-1z" fill="currentColor"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row gap-3 items-center justify-between text-sm text-white/75">
                <div>© {{ date('Y') }} {{ config('app.name', 'SD Islam Al Azhar') }}. All rights reserved.</div>
                <div class="flex items-center gap-2">
                    <span class="text-[color:var(--sdi-gold)] font-extrabold">✦</span>
                    <span>Berilmu • Berakhlak • Berkah</span>
                </div>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
