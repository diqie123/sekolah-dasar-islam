@extends('admin.layouts.app', ['pageTitle' => 'Dashboard'])

@section('content')
@php
    $fallbackSchoolName = config('app.name') === 'Laravel'
        ? 'SD Islam Al Azhar'
        : config('app.name', 'SD Islam Al Azhar');

    $schoolName = $siteSettings?->school_name ?: $fallbackSchoolName;
@endphp
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="text-2xl font-extrabold text-slate-900">Ringkasan</div>
        <div class="mt-1 text-sm font-semibold text-slate-600">Pantau aktivitas terbaru dan akses cepat ke modul admin.</div>
    </div>

    <form method="post" action="{{ route('admin.contact-messages.mark-all-read') }}">
        @csrf
        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#D4AF37] text-slate-900 text-sm font-extrabold hover:brightness-95">
            Tandai semua pesan kontak sebagai dibaca
        </button>
    </form>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">
            <div class="min-w-0">
                <div class="text-lg font-extrabold text-slate-900">Title Website</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">Digunakan untuk judul tab browser dan nama website.</div>
                <div class="mt-4 rounded-2xl bg-slate-50 px-4 py-3">
                    <div class="text-xs font-extrabold text-slate-500">Title saat ini</div>
                    <div class="mt-1 font-extrabold text-slate-900">{{ $siteSettings?->school_name ?: '—' }}</div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('admin.site-settings.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">
                    Pengaturan Lengkap
                </a>
            </div>
        </div>

        <div class="mt-5 grid gap-3">
            <form method="post" action="{{ route('admin.dashboard.site-title.update') }}" class="grid sm:grid-cols-[1fr_auto] gap-3 items-start">
                @csrf
                <div>
                    <label class="text-sm font-extrabold text-slate-800">Title Website</label>
                    <input name="school_name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('school_name', $siteSettings?->school_name) }}" placeholder="Contoh: SD Islam Al Azhar" required>
                    @error('school_name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                </div>
                <div class="sm:pt-8 flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#1E5631] text-white font-extrabold hover:brightness-110">
                        Simpan
                    </button>
                </div>
            </form>

            <form method="post" action="{{ route('admin.dashboard.site-title.destroy') }}">
                @csrf
                @method('delete')
                <button type="submit" class="inline-flex items-center justify-center px-4 py-3 rounded-2xl border border-red-200 text-red-700 font-extrabold hover:bg-red-50">
                    Hapus Title
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="text-lg font-extrabold text-slate-900">Logo Sekolah</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">Dipakai pada header website.</div>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-4">
            <div class="h-14 w-14 rounded-2xl overflow-hidden border border-slate-200 bg-white shrink-0 flex items-center justify-center">
                @if($siteSettings?->school_logo)
                    <img src="{{ asset('storage/'.$siteSettings->school_logo) }}" alt="Logo Sekolah" class="h-full w-full object-contain p-2" onerror="this.classList.add('hidden')">
                @else
                    <div class="text-xs font-extrabold text-slate-400">Belum ada</div>
                @endif
            </div>
            <div class="text-sm font-semibold text-slate-600 min-w-0">
                {{ $siteSettings?->school_logo ?: '—' }}
            </div>
        </div>

        <div class="mt-5 grid gap-3">
            <form method="post" action="{{ route('admin.dashboard.site-logo.update') }}" enctype="multipart/form-data" class="grid sm:grid-cols-[1fr_auto] gap-3 items-start">
                @csrf
                <div>
                    <label class="text-sm font-extrabold text-slate-800">Upload Logo</label>
                    <input name="school_logo" type="file" accept="image/*" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" required>
                    @error('school_logo') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                </div>
                <div class="sm:pt-8 flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#1E5631] text-white font-extrabold hover:brightness-110">
                        Simpan
                    </button>
                </div>
            </form>

            <form method="post" action="{{ route('admin.dashboard.site-logo.destroy') }}">
                @csrf
                @method('delete')
                <button type="submit" class="inline-flex items-center justify-center px-4 py-3 rounded-2xl border border-red-200 text-red-700 font-extrabold hover:bg-red-50">
                    Hapus Logo
                </button>
            </form>
        </div>
    </div>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="min-w-0">
            <div class="inline-flex items-center gap-2 rounded-full bg-[#1E5631]/10 px-4 py-2 text-sm font-extrabold text-[#1E5631]">
                <span class="h-2 w-2 rounded-full bg-[#D4AF37]"></span>
                <span>Akreditasi A • Kurikulum Merdeka • Tahfizh Harian</span>
            </div>
            <div class="mt-4 text-xl font-extrabold text-slate-900 truncate">{{ $schoolName }}</div>
            <div class="mt-1 text-sm font-semibold text-slate-600">
                Panel ini digunakan untuk mengelola konten website sekolah secara terpusat.
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">
                Lihat Website
            </a>
            <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#1E5631] text-white font-extrabold hover:brightness-110">
                Tulis Berita
            </a>
        </div>
    </div>
</div>

<div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Jumlah Berita</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['posts'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Kelola berita sekolah</div>
    </a>

    <a href="{{ route('admin.galleries.index') }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Jumlah Galeri</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['galleries'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Atur album & foto</div>
    </a>

    <a href="{{ route('admin.teachers.index') }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Jumlah Guru</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['teachers'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Data guru & staf</div>
    </a>

    <a href="{{ route('admin.programs.index') }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Jumlah Program</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['programs'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Program akademik & unggulan</div>
    </a>

    <a href="{{ route('admin.site-settings.index') }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Pengaturan Website</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['site_settings'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Kontak, lokasi, dan footer</div>
    </a>

    <a href="{{ route('admin.contact-messages.index') }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Pesan Kontak Baru</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['contact_unread'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Belum dibaca</div>
    </a>

    <a href="{{ route('admin.student-registrations.index') }}" class="rounded-3xl border border-slate-200 bg-white p-6 hover:bg-slate-50">
        <div class="text-sm font-extrabold text-slate-900">Pendaftaran Siswa Baru</div>
        <div class="mt-2 text-3xl font-extrabold text-[#1E5631]">{{ $stats['registrations_new'] ?? 0 }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-600">Status: new</div>
    </a>
</div>

<div class="mt-10 grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <div class="text-lg font-extrabold text-slate-900">Statistik Pendaftaran (6 bulan)</div>
            <div class="text-sm font-semibold text-slate-600">Chart.js</div>
        </div>
        <div class="mt-4">
            <canvas id="registrationsChart" height="120" data-labels='@json(($chartLabels ?? collect())->values())' data-data='@json(($chartData ?? collect())->values())'></canvas>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-lg font-extrabold text-slate-900">Akses Cepat</div>
        <div class="mt-4 grid gap-2 text-sm font-extrabold">
            <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}" class="px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100">Tambah Berita</a>
            <a href="{{ route('admin.galleries.create') }}" class="px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100">Tambah Galeri</a>
            <a href="{{ route('admin.teachers.create') }}" class="px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100">Tambah Guru</a>
            <a href="{{ route('admin.programs.create') }}" class="px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100">Tambah Program</a>
            <a href="{{ route('admin.site-settings.create') }}" class="px-4 py-3 rounded-2xl bg-slate-50 hover:bg-slate-100">Kelola Footer & Kontak</a>
        </div>
    </div>
</div>

<div class="mt-10 grid lg:grid-cols-3 gap-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <div class="text-lg font-extrabold text-slate-900">5 Berita Terbaru</div>
            <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}" class="text-sm font-extrabold text-[#1E5631] hover:underline">Lihat semua</a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($recentPosts ?? [] as $post)
                <a class="block py-3 hover:bg-slate-50 rounded-xl px-2" href="{{ route('admin.posts.edit', $post) }}">
                    <div class="text-sm font-extrabold text-slate-900 line-clamp-2">{{ $post->title }}</div>
                    <div class="mt-1 text-xs font-semibold text-slate-600 flex items-center justify-between gap-3">
                        <span>{{ $post->created_at?->format('d M Y') }}</span>
                        <span class="uppercase">{{ $post->status }}</span>
                    </div>
                </a>
            @empty
                <div class="py-6 text-sm font-semibold text-slate-600">Belum ada berita.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <div class="text-lg font-extrabold text-slate-900">5 Pendaftaran Terbaru</div>
            <a href="{{ route('admin.student-registrations.index') }}" class="text-sm font-extrabold text-[#1E5631] hover:underline">Lihat semua</a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($recentRegistrations ?? [] as $registration)
                <a class="block py-3 hover:bg-slate-50 rounded-xl px-2" href="{{ route('admin.student-registrations.show', $registration) }}">
                    <div class="text-sm font-extrabold text-slate-900 line-clamp-2">{{ $registration->student_full_name }}</div>
                    <div class="mt-1 text-xs font-semibold text-slate-600 flex items-center justify-between gap-3">
                        <span>{{ $registration->created_at?->format('d M Y') }}</span>
                        <span class="uppercase">{{ $registration->status }}</span>
                    </div>
                </a>
            @empty
                <div class="py-6 text-sm font-semibold text-slate-600">Belum ada pendaftaran.</div>
            @endforelse
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <div class="text-lg font-extrabold text-slate-900">5 Pesan Kontak Terbaru</div>
            <a href="{{ route('admin.contact-messages.index') }}" class="text-sm font-extrabold text-[#1E5631] hover:underline">Lihat semua</a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($recentContactMessages ?? [] as $message)
                <a class="block py-3 hover:bg-slate-50 rounded-xl px-2" href="{{ route('admin.contact-messages.show', $message) }}">
                    <div class="text-sm font-extrabold text-slate-900 line-clamp-2">{{ $message->subject }}</div>
                    <div class="mt-1 text-xs font-semibold text-slate-600 flex items-center justify-between gap-3">
                        <span>{{ $message->created_at?->format('d M Y') }}</span>
                        <span class="{{ $message->read_at ? 'text-slate-500' : 'text-[#1E5631]' }}">{{ $message->read_at ? 'dibaca' : 'baru' }}</span>
                    </div>
                </a>
            @empty
                <div class="py-6 text-sm font-semibold text-slate-600">Belum ada pesan kontak.</div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const el = document.getElementById('registrationsChart');
        if (!el) return;

        const labels = JSON.parse(el.dataset.labels || '[]');
        const data = JSON.parse(el.dataset.data || '[]');

        new Chart(el, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendaftaran',
                    data: data,
                    borderColor: '#1E5631',
                    backgroundColor: 'rgba(30, 86, 49, 0.15)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: '#D4AF37',
                    pointBorderColor: '#1E5631',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    })();
</script>
@endsection
