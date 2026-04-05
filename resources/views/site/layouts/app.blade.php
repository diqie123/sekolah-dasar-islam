<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? ($siteSettings?->school_name ?: config('app.name', 'SD Islam Al Azhar')) }}</title>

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
        html{ font-size:16px; }
        body{ font-family: var(--font-body); }
        h1,h2,h3,h4,.font-heading{ font-family: var(--font-heading); }
    </style>

    @if (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @elseif (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-white text-slate-800">
<div class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10">
            <div class="h-16 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl flex items-center justify-center shadow-sm overflow-hidden {{ $siteSettings?->school_logo ? 'bg-white' : 'bg-[color:var(--sdi-green-900)] text-white' }}">
                        @if($siteSettings?->school_logo)
                            <img src="{{ asset('storage/'.$siteSettings->school_logo) }}" alt="Logo Sekolah" class="h-full w-full object-contain p-1" onerror="this.classList.add('hidden')">
                        @else
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3l8 6v11a1 1 0 0 1-1 1h-5v-7H10v7H5a1 1 0 0 1-1-1V9l8-6z" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                        @endif
                    </div>
                    <div class="leading-tight">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">{{ $siteSettings?->school_name ?: config('app.name', 'SD Islam Al Azhar') }}</div>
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

                    <button type="button" class="lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl border border-slate-200 hover:bg-slate-50" aria-label="Buka menu" dusk="mobile-menu-button" onclick="document.getElementById('sdiMobileNav').classList.toggle('hidden')">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="sdiMobileNav" class="lg:hidden hidden pb-4" dusk="mobile-menu">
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
        @if (session('status'))
            <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10 pt-6">
                <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[color:var(--sdi-green-900)] text-white">
        @php
            $footerSchoolName = $siteSettings?->school_name ?: config('app.name', 'SD Islam Al Azhar');
            $footerDescription = $siteSettings?->footer_description ?: "Mencetak Generasi Qur'ani yang Berakhlakul Karimah melalui pendidikan yang hangat, disiplin, dan berorientasi karakter.";
            $footerBadgeText = $siteSettings?->footer_badge_text ?: "Akhlak • Ilmu • Qur'an";
            $footerMotto = $siteSettings?->footer_motto ?: 'Berilmu • Berakhlak • Berkah';
            $footerAddress = $siteSettings?->address ?: "Jl. Pendidikan Islami No. 1\nKecamatan Amanah, Kota Sejahtera\nKode Pos 12345";
            $footerOperationalHours = $siteSettings?->operational_hours ?: 'Senin–Jumat: 07.00–15.00';
            $footerPhoneDisplay = $siteSettings?->phone_display ?: '+62 812-0000-0000';
            $footerWhatsappNumber = $siteSettings?->whatsapp_number ?: '6281200000000';
            $footerEmail = $siteSettings?->email ?: 'info@sdislam.sch.id';
            $footerWhatsappUrl = 'https://wa.me/'.$footerWhatsappNumber;
            $footerInstagramUrl = $siteSettings?->instagram_url ?: '#';
            $footerYoutubeUrl = $siteSettings?->youtube_url ?: '#';
            $footerFacebookUrl = $siteSettings?->facebook_url ?: '#';
        @endphp
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10 py-12">
            <div class="grid gap-10 md:grid-cols-4">
                <div class="space-y-3">
                    <div class="font-heading text-xl font-extrabold">{{ $footerSchoolName }}</div>
                    <p class="text-white/80 text-sm leading-relaxed">
                        {{ $footerDescription }}
                    </p>
                    <div class="inline-flex items-center gap-2 rounded-2xl bg-white/10 px-4 py-2 text-sm font-semibold">
                        <span class="h-2 w-2 rounded-full bg-[color:var(--sdi-gold)]"></span>
                        <span>{{ $footerBadgeText }}</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="font-heading font-extrabold">Alamat</div>
                    <p class="text-white/80 text-sm leading-relaxed">
                        {!! nl2br(e($footerAddress)) !!}
                    </p>
                    <div class="text-white/80 text-sm">
                        {{ $footerOperationalHours }}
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
                        <a class="text-white/85 hover:text-white font-semibold" href="{{ $footerWhatsappUrl }}" target="_blank" rel="noopener noreferrer">{{ $footerPhoneDisplay }}</a>
                        <a class="text-white/85 hover:text-white font-semibold" href="mailto:{{ $footerEmail }}">{{ $footerEmail }}</a>
                        <div class="flex items-center gap-3 pt-2">
                            <a class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center" href="{{ $footerInstagramUrl }}" aria-label="Instagram" @if($footerInstagramUrl !== '#') target="_blank" rel="noopener noreferrer" @endif>
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M17.5 6.5h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </a>
                            <a class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center" href="{{ $footerYoutubeUrl }}" aria-label="YouTube" @if($footerYoutubeUrl !== '#') target="_blank" rel="noopener noreferrer" @endif>
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M20 12c0-2.5-.3-4.1-.6-5-.3-.9-1-1.6-1.9-1.9C16.6 4.8 14.9 4.5 12 4.5s-4.6.3-5.5.6c-.9.3-1.6 1-1.9 1.9C4.3 7.9 4 9.5 4 12s.3 4.1.6 5c.3.9 1 1.6 1.9 1.9.9.3 2.6.6 5.5.6s4.6-.3 5.5-.6c.9-.3 1.6-1 1.9-1.9.3-.9.6-2.5.6-5z" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M11 10l4 2-4 2v-4z" fill="currentColor"/>
                                </svg>
                            </a>
                            <a class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center" href="{{ $footerFacebookUrl }}" aria-label="Facebook" @if($footerFacebookUrl !== '#') target="_blank" rel="noopener noreferrer" @endif>
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M14 8h2V5h-2a4 4 0 0 0-4 4v3H8v3h2v6h3v-6h3l1-3h-4V9a1 1 0 0 1 1-1z" fill="currentColor"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row gap-3 items-center justify-between text-sm text-white/75">
                <div>© {{ date('Y') }} {{ $footerSchoolName }}. All rights reserved.</div>
                <div class="flex items-center gap-2">
                    <span class="text-[color:var(--sdi-gold)] font-extrabold">✦</span>
                    <span>{{ $footerMotto }}</span>
                </div>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
