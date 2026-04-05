@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">Program Pendidikan</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">Program Pendidikan</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">
                Program terstruktur untuk mendukung akademik, Qur'an, dan pembentukan adab anak.
            </p>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Qur'ani</span>
                </div>
                <div class="mt-4 font-heading text-xl font-extrabold text-slate-900">Tahfizh & Tahsin</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Target hafalan bertahap, muraja'ah, dan pembinaan makharij serta tajwid.
                </p>
                <div class="mt-5 grid gap-2 text-sm font-semibold text-slate-700">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Setoran harian</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Muraja'ah terpandu</div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Akademik</span>
                </div>
                <div class="mt-4 font-heading text-xl font-extrabold text-slate-900">Kurikulum Merdeka</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Pembelajaran aktif berbasis proyek untuk literasi, numerasi, sains, dan kreativitas.
                </p>
                <div class="mt-5 grid gap-2 text-sm font-semibold text-slate-700">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Proyek tematik</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Penilaian formatif</div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Karakter</span>
                </div>
                <div class="mt-4 font-heading text-xl font-extrabold text-slate-900">Adab & Akhlak</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Pembiasaan salam, disiplin, tanggung jawab, dan kepedulian sosial dalam keseharian.
                </p>
                <div class="mt-5 grid gap-2 text-sm font-semibold text-slate-700">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Buku penghubung</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Pembiasaan harian</div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Bahasa</span>
                </div>
                <div class="mt-4 font-heading text-xl font-extrabold text-slate-900">Bahasa Arab & Inggris</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Pembelajaran bertahap dengan latihan kosakata dan percakapan sederhana.
                </p>
                <div class="mt-5 grid gap-2 text-sm font-semibold text-slate-700">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Percakapan tematik</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Kosakata harian</div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Talenta</span>
                </div>
                <div class="mt-4 font-heading text-xl font-extrabold text-slate-900">Seni & Kreativitas</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Kegiatan keterampilan, proyek seni, dan pembiasaan kreatif yang positif.
                </p>
                <div class="mt-5 grid gap-2 text-sm font-semibold text-slate-700">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Karya tematik</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Pameran karya</div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Ekstrakurikuler</span>
                </div>
                <div class="mt-4 font-heading text-xl font-extrabold text-slate-900">Ekskul Islami</div>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Tahfizh, hadroh, pramuka islami, olahraga, dan kegiatan sosial.
                </p>
                <div class="mt-5 grid gap-2 text-sm font-semibold text-slate-700">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Hadroh</div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">Pramuka Islami</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
