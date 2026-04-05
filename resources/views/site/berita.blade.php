@extends('site.layouts.app')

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

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse(($posts ?? collect()) as $p)
                <article class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between gap-3">
                        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-[color:var(--sdi-green-900)]">
                            <span class="text-[color:var(--sdi-gold)]">✦</span>
                            <span>Berita</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-500">
                            {{ optional($p->published_at)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <h2 class="mt-4 font-heading text-xl font-extrabold text-slate-900">{{ $p->title }}</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($p->content), 140) }}
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('berita.show', $p) }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-[color:var(--sdi-green-900)] hover:underline">
                            <span>Baca selengkapnya</span>
                            <span class="text-[color:var(--sdi-gold)]">→</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm text-slate-600 lg:col-span-3">
                    Belum ada berita yang dipublikasikan.
                </div>
            @endforelse
        </div>

        @if(method_exists($posts, 'links'))
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

