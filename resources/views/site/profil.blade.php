@extends('site.layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">Tentang Kami</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">Tentang Kami</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">
                Profil sekolah, visi-misi, dan komitmen kami dalam mendampingi tumbuh kembang anak dengan nilai islami.
            </p>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-slate-100 p-7 shadow-sm bg-white">
                    <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-[color:var(--sdi-green-900)]">
                        <span class="text-[color:var(--sdi-gold)]">✦</span>
                        <span>Profil Sekolah</span>
                    </div>
                    <h2 class="mt-4 font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">{{ config('app.name', 'SD Islam Al Azhar') }}</h2>
                    <p class="mt-3 text-slate-600 leading-relaxed">
                        Kami adalah sekolah dasar Islam yang berfokus pada pembentukan akhlak, penguatan kemampuan akademik, serta pembiasaan ibadah dan cinta Al-Qur'an.
                        Proses belajar didesain ramah anak, aktif, dan berorientasi karakter.
                    </p>
                    <div class="mt-6 grid sm:grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                            <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Nilai Utama</div>
                            <div class="mt-2 text-sm text-slate-600">Amanah, disiplin, adab, tanggung jawab, peduli.</div>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                            <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Pendekatan</div>
                            <div class="mt-2 text-sm text-slate-600">Pembelajaran aktif, proyek, pembiasaan, dan keteladanan.</div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 grid gap-5">
                    <div class="rounded-3xl border border-slate-100 p-7 shadow-sm bg-white">
                        <div class="font-heading text-xl font-extrabold text-slate-900">Visi</div>
                        <p class="mt-2 text-slate-600">Terwujudnya generasi beriman, berilmu, dan berakhlakul karimah.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-100 p-7 shadow-sm bg-white">
                        <div class="font-heading text-xl font-extrabold text-slate-900">Misi</div>
                        <ul class="mt-3 grid gap-2 text-slate-600 list-disc pl-5">
                            <li>Menanamkan aqidah, adab, dan pembiasaan ibadah harian.</li>
                            <li>Menguatkan literasi, numerasi, sains, dan kreativitas anak.</li>
                            <li>Mengembangkan tahfizh dan tahsin secara bertahap dan konsisten.</li>
                            <li>Membangun kemandirian, kepemimpinan, dan kepedulian sosial.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-slate-100 p-7 shadow-sm bg-white">
                    <div class="font-heading text-xl font-extrabold text-slate-900">Fasilitas Sekolah</div>
                    <p class="mt-2 text-slate-600">Fasilitas disiapkan untuk mendukung proses belajar yang nyaman dan aman.</p>
                    <div class="mt-5 grid gap-3">
                        <div class="rounded-2xl border border-slate-100 p-5">
                            <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Ruang Kelas Nyaman</div>
                            <div class="mt-1 text-sm text-slate-600">Pencahayaan baik dan area belajar tertata.</div>
                        </div>
                        <div class="rounded-2xl border border-slate-100 p-5">
                            <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Perpustakaan & Literasi</div>
                            <div class="mt-1 text-sm text-slate-600">Koleksi bacaan anak dan ruang baca.</div>
                        </div>
                        <div class="rounded-2xl border border-slate-100 p-5">
                            <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Musholla</div>
                            <div class="mt-1 text-sm text-slate-600">Shalat berjamaah dan pembinaan adab.</div>
                        </div>
                        <div class="rounded-2xl border border-slate-100 p-5">
                            <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Lapangan & Area Bermain</div>
                            <div class="mt-1 text-sm text-slate-600">Aktivitas olahraga dan permainan edukatif.</div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-3xl bg-[color:var(--sdi-green-900)] text-white p-7">
                    <div class="font-heading text-xl font-extrabold">Komitmen Kami</div>
                    <p class="mt-2 text-white/85 leading-relaxed">Menciptakan lingkungan belajar yang aman, hangat, dan berorientasi pembentukan adab.</p>
                    <div class="mt-5 grid gap-3 text-sm font-semibold text-white/90">
                        <div class="rounded-2xl bg-white/10 px-5 py-3">Pendampingan karakter harian</div>
                        <div class="rounded-2xl bg-white/10 px-5 py-3">Kolaborasi sekolah–orang tua</div>
                        <div class="rounded-2xl bg-white/10 px-5 py-3">Pembelajaran kreatif dan aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

