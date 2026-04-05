@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">Galeri</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">Galeri</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">
                Dokumentasi kegiatan, pembelajaran, dan momen kebersamaan yang penuh nilai.
            </p>
        </div>
    </div>
</section>

@php
    $photos = [
        ['src' => asset('images/galeri-1.jpg'), 'alt' => 'Kegiatan kelas'],
        ['src' => asset('images/galeri-2.jpg'), 'alt' => 'Tahfizh bersama'],
        ['src' => asset('images/galeri-3.jpg'), 'alt' => 'Prakarya'],
        ['src' => asset('images/galeri-4.jpg'), 'alt' => 'Kegiatan olahraga'],
        ['src' => asset('images/galeri-5.jpg'), 'alt' => 'Literasi'],
        ['src' => asset('images/galeri-6.jpg'), 'alt' => 'Kegiatan sekolah'],
        ['src' => asset('images/galeri-7.jpg'), 'alt' => 'Pembiasaan adab'],
        ['src' => asset('images/galeri-8.jpg'), 'alt' => 'Kegiatan hadroh'],
        ['src' => asset('images/galeri-9.jpg'), 'alt' => 'Kunjungan edukasi'],
    ];
@endphp

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="columns-2 md:columns-3 gap-4 [column-fill:_balance]">
            @foreach($photos as $p)
                <button type="button" class="mb-4 w-full break-inside-avoid rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition bg-white"
                        data-lightbox-src="{{ $p['src'] }}"
                        data-lightbox-alt="{{ $p['alt'] }}"
                        onclick="window.SdiLightbox.open(this)">
                    <div class="relative">
                        <img src="{{ $p['src'] }}" alt="{{ $p['alt'] }}" class="w-full h-auto object-cover" onerror="this.remove()">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/35 via-transparent to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 text-left">
                            <div class="text-white text-sm font-extrabold drop-shadow">{{ $p['alt'] }}</div>
                        </div>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</section>

<div id="sdiLightbox" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-950/80" onclick="window.SdiLightbox.close()"></div>
    <div class="relative h-full w-full flex items-center justify-center p-4">
        <div class="max-w-5xl w-full">
            <div class="flex items-center justify-between mb-3">
                <div id="sdiLightboxCaption" class="text-white font-extrabold"></div>
                <button type="button" class="h-10 w-10 rounded-xl bg-white/10 hover:bg-white/15 flex items-center justify-center text-white" aria-label="Tutup" onclick="window.SdiLightbox.close()">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
            <div class="rounded-3xl overflow-hidden border border-white/10 bg-black">
                <img id="sdiLightboxImg" src="" alt="" class="w-full h-auto object-contain max-h-[75vh]">
            </div>
        </div>
    </div>
</div>

<script>
    window.SdiLightbox = {
        open(btn) {
            const src = btn?.dataset?.lightboxSrc || '';
            const alt = btn?.dataset?.lightboxAlt || '';
            const wrap = document.getElementById('sdiLightbox');
            const img = document.getElementById('sdiLightboxImg');
            const cap = document.getElementById('sdiLightboxCaption');

            if (!wrap || !img || !cap || !src) return;

            img.src = src;
            img.alt = alt;
            cap.textContent = alt;
            wrap.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        },
        close() {
            const wrap = document.getElementById('sdiLightbox');
            const img = document.getElementById('sdiLightboxImg');
            if (!wrap || !img) return;
            wrap.classList.add('hidden');
            img.src = '';
            document.body.style.overflow = '';
        }
    };

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') window.SdiLightbox.close();
    });
</script>
@endsection
