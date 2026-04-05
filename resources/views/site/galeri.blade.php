@extends('site.layouts.app')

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

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse(($galleries ?? collect()) as $gallery)
                <a href="{{ route('galeri.show', $gallery) }}" class="group rounded-3xl border border-slate-100 bg-white shadow-sm hover:shadow-md transition overflow-hidden">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        @php
                            $cover = $gallery->images->first();
                            $coverSrc = $cover?->thumbnail_path ? asset('storage/'.$cover->thumbnail_path) : ($cover?->image_path ? asset('storage/'.$cover->image_path) : null);
                        @endphp
                        @if($coverSrc)
                            <img src="{{ $coverSrc }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover group-hover:scale-[1.02] transition" onerror="this.remove()">
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="text-xs font-extrabold text-[color:var(--sdi-green-900)]">{{ $gallery->category ?: 'Galeri' }}</div>
                        <div class="mt-2 font-heading text-lg font-extrabold text-slate-900">{{ $gallery->title }}</div>
                        @if($gallery->description)
                            <div class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $gallery->description }}</div>
                        @endif
                        <div class="mt-4 inline-flex items-center gap-2 text-sm font-extrabold text-slate-900">
                            <span>Lihat</span>
                            <span class="text-[color:var(--sdi-gold)]">→</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm text-slate-600 lg:col-span-3">
                    Galeri belum tersedia. Silakan tambahkan melalui menu admin.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

