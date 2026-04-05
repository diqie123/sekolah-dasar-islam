@extends('site.layouts.app')

@section('content')
@php
    $fallbackSchoolName = config('app.name') === 'Laravel'
        ? 'SD Islam Al Azhar'
        : config('app.name', 'SD Islam Al Azhar');

    $schoolName = $siteSettings?->school_name ?: $fallbackSchoolName;
@endphp
<section class="relative overflow-hidden">
    <div class="absolute inset-0">
        <div
            class="absolute inset-0"
            style="background: radial-gradient(1200px circle at 15% 10%, rgba(212,175,55,0.35), transparent 55%), radial-gradient(900px circle at 85% 80%, rgba(166,216,166,0.28), transparent 55%), rgba(15, 76, 45, 0.85);"
        ></div>
    </div>
    <div class="relative max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10 py-16 sm:py-20 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-12">
                <div class="grid gap-4">
                    <div class="rounded-3xl border border-white/15 bg-white/5 overflow-hidden shadow-sm">
                        <div class="aspect-[16/10] relative bg-black/10">
                            <div class="absolute inset-0" style="background: radial-gradient(1000px circle at 20% 0%, rgba(212,175,55,0.22), transparent 55%), radial-gradient(900px circle at 90% 80%, rgba(16,185,129,0.22), transparent 60%), rgba(255,255,255,0.06);"></div>
                            <div class="absolute inset-0 flex items-center justify-center text-white/85">
                                <div class="text-center px-6">
                                    <div class="font-heading font-extrabold text-lg">Foto Sekolah</div>
                                    <div class="mt-1 text-sm font-semibold text-white/70">Upload di Admin → Pengaturan Website</div>
                                </div>
                            </div>

                            @if(isset($schoolPhotoUrl) && $schoolPhotoUrl)
                                <img src="{{ $schoolPhotoUrl }}" alt="{{ $schoolPhotoAlt ?? 'Foto Sekolah' }}" class="absolute inset-0 h-full w-full object-cover" onerror="this.classList.add('hidden')">
                            @elseif(isset($schoolPhoto) && $schoolPhoto)
                                @php
                                    $schoolSrc = asset('storage/'.($schoolPhoto->thumbnail_path ?: $schoolPhoto->image_path));
                                    $schoolAlt = $schoolPhoto->alt ?: 'Foto Sekolah';
                                @endphp
                                <img src="{{ $schoolSrc }}" alt="{{ $schoolAlt }}" class="absolute inset-0 h-full w-full object-cover" onerror="this.classList.add('hidden')">
                            @endif
                        </div>
                        <div class="px-5 py-4 text-white">
                            <div class="text-sm font-extrabold">Foto Sekolah</div>
                            <div class="mt-1 text-xs font-semibold text-white/70">Suasana belajar yang nyaman dan islami</div>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-white/15 bg-white/5 p-6 text-white shadow-sm">
                        <div class="text-sm font-extrabold text-white/90">Kepala Sekolah</div>
                        <div class="mt-4 flex items-start gap-4">
                            <div class="h-20 w-20 rounded-2xl overflow-hidden border border-white/15 bg-white/10 shrink-0 relative">
                                <div class="absolute inset-0 flex items-center justify-center text-white/70 font-extrabold">KS</div>
                                @if(isset($headmaster) && $headmaster?->photo)
                                    <img src="{{ asset('storage/'.$headmaster->photo) }}" alt="{{ $headmaster->name }}" class="absolute inset-0 h-full w-full object-cover" onerror="this.classList.add('hidden')">
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="font-heading text-xl font-extrabold">
                                    {{ $headmaster?->name ?: 'Belum diatur' }}
                                </div>
                                <div class="mt-1 text-sm font-semibold text-white/80">
                                    {{ $headmaster?->position ?: 'Tambahkan data Kepala Sekolah di menu Admin → Guru' }}
                                </div>
                            </div>
                        </div>

                        @if($headmaster?->short_bio)
                            <p class="mt-4 text-white/85 leading-relaxed">
                                {{ $headmaster->short_bio }}
                            </p>
                        @else
                            <p class="mt-4 text-white/85 leading-relaxed">
                                InsyaAllah kami mendampingi anak dengan keteladanan, disiplin, dan pembelajaran yang menyenangkan.
                            </p>
                        @endif

                        <div class="mt-6 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('guru') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-[color:var(--sdi-green-900)] font-extrabold hover:brightness-95">
                                Lihat Guru & Staf
                            </a>
                            <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white/10 border border-white/15 font-extrabold text-white hover:bg-white/15">
                                Hubungi Sekolah
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-12">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-white/90 text-sm font-semibold">
                        <span class="h-2 w-2 rounded-full bg-[color:var(--sdi-gold)]"></span>
                        <span>Akreditasi A • Kurikulum Merdeka • Tahfizh Harian</span>
                    </div>
                    <h1 class="mt-5 font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white">
                        {{ $schoolName }}
                    </h1>
                    <p class="mt-4 text-white/85 text-lg leading-relaxed">
                        Mencetak Generasi Qur'ani yang Berakhlakul Karimah melalui pembelajaran aktif, lingkungan islami, dan pendampingan karakter.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('program') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-white text-[color:var(--sdi-green-900)] font-extrabold shadow-sm hover:brightness-95">
                            Lihat Program
                        </a>
                        <a href="{{ route('kontak') }}#pendaftaran" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[color:var(--sdi-gold)] text-slate-900 font-extrabold shadow-sm hover:brightness-95">
                            Pendaftaran
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-2 sm:grid-cols-3 gap-4 text-white">
                        <div class="rounded-2xl bg-white/10 px-4 py-4">
                            <div class="font-heading text-2xl font-extrabold">{{ ($homeStats['teachers'] ?? 0) > 0 ? (($homeStats['teachers'] ?? 0).'+' ) : 0 }}</div>
                            <div class="text-sm text-white/80 font-semibold">Guru & Pembina</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 px-4 py-4">
                            <div class="font-heading text-2xl font-extrabold">{{ $homeStats['programs'] ?? 0 }}</div>
                            <div class="text-sm text-white/80 font-semibold">Program Unggulan</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 px-4 py-4 col-span-2 sm:col-span-1">
                            <div class="font-heading text-2xl font-extrabold">{{ ($homeStats['galleries'] ?? 0) > 0 ? (($homeStats['galleries'] ?? 0).'+' ) : 0 }}</div>
                            <div class="text-sm text-white/80 font-semibold">Galeri Kegiatan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid lg:grid-cols-2 gap-10 items-start">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Visi & Misi</span>
                </div>
                <h2 class="mt-4 font-heading text-3xl font-extrabold text-slate-900">
                    Pendidikan Islami yang hangat, terarah, dan membentuk karakter
                </h2>
                <p class="mt-4 text-slate-600 leading-relaxed">
                    Kami menghadirkan pembelajaran yang menyenangkan untuk anak, dipadu pembiasaan ibadah, adab, dan cinta Al-Qur'an.
                    Setiap anak didampingi untuk tumbuh percaya diri, berprestasi, dan berakhlak mulia.
                </p>
                <div class="mt-6 grid gap-3">
                    <div class="rounded-2xl border border-slate-100 p-5 bg-white shadow-sm">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Visi</div>
                        <div class="mt-2 text-slate-600">Terwujudnya generasi beriman, berilmu, dan berakhlakul karimah.</div>
                    </div>
                    <div class="rounded-2xl border border-slate-100 p-5 bg-white shadow-sm">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Misi</div>
                        <ul class="mt-2 text-slate-600 grid gap-2 list-disc pl-5">
                            <li>Menanamkan aqidah, adab, dan pembiasaan ibadah harian.</li>
                            <li>Menguatkan literasi, numerasi, sains, dan kreativitas anak.</li>
                            <li>Mengembangkan tahfizh dan tahsin secara bertahap dan konsisten.</li>
                            <li>Membangun kemandirian, kepemimpinan, dan kepedulian sosial.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-gradient-to-br from-emerald-50 via-white to-amber-50 p-6 sm:p-8 shadow-sm">
                <div class="font-heading text-2xl font-extrabold text-slate-900">Fasilitas Sekolah</div>
                <p class="mt-2 text-slate-600">Lingkungan yang aman, bersih, dan mendukung belajar aktif.</p>
                <div class="mt-6 grid sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-white border border-slate-100 p-5">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Ruang Kelas</div>
                        <div class="mt-1 text-sm text-slate-600">Nyaman, terang, dan ber-AC/ventilasi baik.</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-slate-100 p-5">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Perpustakaan</div>
                        <div class="mt-1 text-sm text-slate-600">Literasi anak dan pojok baca islami.</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-slate-100 p-5">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">Musholla</div>
                        <div class="mt-1 text-sm text-slate-600">Pembiasaan shalat berjamaah dan adab.</div>
                    </div>
                    <div class="rounded-2xl bg-white border border-slate-100 p-5">
                        <div class="font-heading font-extrabold text-[color:var(--sdi-green-900)]">UKS & Kantin</div>
                        <div class="mt-1 text-sm text-slate-600">Sehat, bersih, dan ramah anak.</div>
                    </div>
                </div>

                <div class="mt-8 rounded-2xl bg-[color:var(--sdi-green-900)] text-white p-6">
                    <div class="font-heading font-extrabold text-lg">Ekstrakurikuler Unggulan</div>
                    <div class="mt-4 grid sm:grid-cols-2 gap-3 text-sm font-semibold text-white/90">
                        <div class="rounded-xl bg-white/10 px-4 py-3">Tahfizh & Tahsin</div>
                        <div class="rounded-xl bg-white/10 px-4 py-3">Hadroh</div>
                        <div class="rounded-xl bg-white/10 px-4 py-3">Pramuka Islami</div>
                        <div class="rounded-xl bg-white/10 px-4 py-3">Sains & Robotik Dasar</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-slate-50">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="flex items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Program Pendidikan</span>
                </div>
                <h2 class="mt-4 font-heading text-3xl font-extrabold text-slate-900">Kurikulum seimbang: akademik, Qur'an, dan karakter</h2>
                <p class="mt-3 text-slate-600">Program dirancang bertahap, terukur, dan menyenangkan untuk anak.</p>
            </div>
            <a href="{{ route('program') }}" class="hidden sm:inline-flex px-4 py-2 rounded-xl bg-white border border-slate-200 font-bold text-slate-800 hover:bg-slate-50">Lihat Semua</a>
        </div>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-sm">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-[color:var(--sdi-green-900)] flex items-center justify-center">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 19a2 2 0 0 0 2 2h12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        <path d="M6 2h12a2 2 0 0 1 2 2v16H6a2 2 0 0 0-2 2V4a2 2 0 0 1 2-2z" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                </div>
                <div class="mt-4 font-heading font-extrabold text-lg">Tahfizh Harian</div>
                <p class="mt-2 text-slate-600 text-sm leading-relaxed">Target hafalan bertahap dengan muraja'ah dan pembinaan adab.</p>
            </div>

            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-sm">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-[color:var(--sdi-green-900)] flex items-center justify-center">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M8 7h8M8 11h5M8 15h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        <path d="M6 3h10l2 2v16H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" stroke="currentColor" stroke-width="1.6"/>
                    </svg>
                </div>
                <div class="mt-4 font-heading font-extrabold text-lg">Literasi & Numerasi</div>
                <p class="mt-2 text-slate-600 text-sm leading-relaxed">Penguatan baca-tulis-hitung dengan metode aktif dan proyek.</p>
            </div>

            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-sm">
                <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-[color:var(--sdi-green-900)] flex items-center justify-center">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3l9 4-9 4-9-4 9-4z" stroke="currentColor" stroke-width="1.6" />
                        <path d="M21 10v6l-9 4-9-4v-6" stroke="currentColor" stroke-width="1.6" />
                    </svg>
                </div>
                <div class="mt-4 font-heading font-extrabold text-lg">Karakter & Adab</div>
                <p class="mt-2 text-slate-600 text-sm leading-relaxed">Pembiasaan salam, sopan santun, disiplin, dan tanggung jawab.</p>
            </div>
        </div>

        <div class="mt-6 sm:hidden">
            <a href="{{ route('program') }}" class="inline-flex w-full justify-center px-4 py-3 rounded-2xl bg-white border border-slate-200 font-bold text-slate-800 hover:bg-slate-50">
                Lihat Semua Program
            </a>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-10">
        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-[color:var(--sdi-green-900)]">
                    <span class="text-[color:var(--sdi-gold)]">✦</span>
                    <span>Berita & Pengumuman</span>
                </div>
                <h2 class="mt-4 font-heading text-3xl font-extrabold text-slate-900">Kegiatan sekolah yang inspiratif</h2>
                <p class="mt-3 text-slate-600">Update kegiatan, prestasi siswa, dan informasi penting.</p>

                <div class="mt-7 grid sm:grid-cols-2 gap-5">
                    <a href="{{ route('berita') }}" class="group rounded-3xl border border-slate-100 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="text-xs font-extrabold text-[color:var(--sdi-green-900)]">Pengumuman</div>
                        <div class="mt-2 font-heading font-extrabold text-lg text-slate-900 group-hover:text-[color:var(--sdi-green-900)]">Penerimaan Siswa Baru</div>
                        <div class="mt-2 text-sm text-slate-600 leading-relaxed">Jadwal seleksi, syarat berkas, dan alur pendaftaran.</div>
                        <div class="mt-4 inline-flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <span>Baca</span>
                            <span class="text-[color:var(--sdi-gold)]">→</span>
                        </div>
                    </a>
                    <a href="{{ route('berita') }}" class="group rounded-3xl border border-slate-100 bg-white p-6 shadow-sm hover:shadow-md transition">
                        <div class="text-xs font-extrabold text-[color:var(--sdi-green-900)]">Kegiatan</div>
                        <div class="mt-2 font-heading font-extrabold text-lg text-slate-900 group-hover:text-[color:var(--sdi-green-900)]">Pekan Literasi Qur'ani</div>
                        <div class="mt-2 text-sm text-slate-600 leading-relaxed">Tilawah, kaligrafi, dan kisah teladan untuk anak.</div>
                        <div class="mt-4 inline-flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <span>Baca</span>
                            <span class="text-[color:var(--sdi-gold)]">→</span>
                        </div>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-[color:var(--sdi-green-900)] p-7 text-white">
                    <div class="font-heading text-xl font-extrabold">Siap bergabung?</div>
                    <p class="mt-2 text-white/85 leading-relaxed">Hubungi kami untuk info program, biaya, dan jadwal kunjungan sekolah.</p>
                    <div class="mt-6 grid gap-3">
                        <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center rounded-2xl bg-white text-[color:var(--sdi-green-900)] font-extrabold px-5 py-3 hover:brightness-95">
                            Kontak Sekarang
                        </a>
                        <a href="{{ route('kontak') }}#pendaftaran" class="inline-flex items-center justify-center rounded-2xl bg-[color:var(--sdi-gold)] text-slate-900 font-extrabold px-5 py-3 hover:brightness-95">
                            Form Pendaftaran
                        </a>
                    </div>
                    <div class="mt-6 text-sm text-white/85 font-semibold">
                        WhatsApp: <span class="text-white">+62 812-0000-0000</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
