@extends('site.layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li><a class="hover:text-slate-900" href="{{ route('berita') }}">Berita</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">{{ $post->title }}</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">{{ $post->title }}</h1>
            <div class="mt-3 text-sm font-semibold text-slate-600">
                {{ optional($post->published_at)->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($post->featured_image)
            <div class="rounded-3xl overflow-hidden border border-slate-100 bg-slate-100 shadow-sm">
                <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover" onerror="this.remove()">
            </div>
        @endif

        <article class="prose prose-slate max-w-none mt-8">
            {!! $post->content !!}
        </article>

        <div class="mt-10">
            <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-[color:var(--sdi-green-900)] hover:underline">
                <span>← Kembali</span>
            </a>
        </div>
    </div>
</section>
@endsection

