@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">Berita & Pengumuman</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">Berita & Pengumuman</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">
                Informasi kegiatan sekolah, prestasi siswa, serta pengumuman penting.
            </p>
        </div>
    </div>
</section>

@php
    $posts = [
        ['tag' => 'Pengumuman', 'title' => 'Penerimaan Siswa Baru 2026/2027', 'date' => '12 Februari 2026', 'excerpt' => 'Informasi alur pendaftaran, jadwal seleksi, dan syarat berkas.'],
        ['tag' => 'Kegiatan', 'title' => 'Pekan Literasi Qur\'ani', 'date' => '05 Februari 2026', 'excerpt' => 'Kegiatan tilawah, kaligrafi, dan kisah teladan untuk anak.'],
        ['tag' => 'Prestasi', 'title' => 'Juara Lomba Sains Tingkat Kota', 'date' => '28 Januari 2026', 'excerpt' => 'Selamat kepada ananda yang meraih prestasi membanggakan.'],
        ['tag' => 'Kegiatan', 'title' => 'Kunjungan Edukasi ke Perpustakaan', 'date' => '21 Januari 2026', 'excerpt' => 'Menumbuhkan minat baca dan kebiasaan literasi sejak dini.'],
        ['tag' => 'Pengumuman', 'title' => 'Jadwal Ujian Tengah Semester', 'date' => '15 Januari 2026', 'excerpt' => 'Jadwal pelaksanaan UTS beserta arahan persiapan belajar.'],
        ['tag' => 'Kegiatan', 'title' => 'Pelatihan Hadroh Siswa', 'date' => '08 Januari 2026', 'excerpt' => 'Melatih kekompakan, ritme, dan adab dalam berkegiatan.'],
    ];
@endphp

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($posts as $p)
                <article class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between gap-3">
                        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                            <span class="text-[color:var(--sdi-gold)]">✦</span>
                            <span>{{ $p['tag'] }}</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-500">{{ $p['date'] }}</div>
                    </div>
                    <h2 class="mt-4 font-heading text-xl font-extrabold text-slate-900">{{ $p['title'] }}</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $p['excerpt'] }}</p>
                    <div class="mt-5">
                        <a href="#" class="inline-flex items-center gap-2 text-sm font-extrabold text-[color:var(--sdi-green-900)] hover:underline">
                            <span>Baca selengkapnya</span>
                            <span class="text-[color:var(--sdi-gold)]">→</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-12 rounded-3xl bg-slate-50 border border-slate-100 p-7 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
            <div>
                <div class="font-heading text-xl font-extrabold text-slate-900">Dapatkan update terbaru</div>
                <div class="mt-1 text-slate-600">Ikuti informasi kegiatan dan pengumuman sekolah.</div>
            </div>
            <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[color:var(--sdi-green-900)] text-white font-extrabold hover:brightness-95">
                Hubungi Admin
            </a>
        </div>
    </div>
</section>
@endsection
