@extends('admin.layouts.app', ['pageTitle' => 'Detail Berita'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Berita</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.posts.edit', $post) }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Judul</div>
        <div class="mt-1 text-xl font-extrabold text-slate-900">{{ $post->title }}</div>
        <div class="mt-2 text-sm font-semibold text-slate-600">Slug: {{ $post->slug }}</div>
        <div class="mt-2 text-sm font-semibold text-slate-600">Status: {{ $post->status }}</div>
        <div class="mt-2 text-sm font-semibold text-slate-600">Published At: {{ $post->published_at?->format('Y-m-d H:i') ?: '-' }}</div>
    </div>

    @if($post->featured_image)
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <div class="text-sm font-extrabold text-slate-500">Featured Image</div>
            <div class="mt-4 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover" onerror="this.remove()">
            </div>
        </div>
    @endif

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Konten</div>
        <div class="prose prose-slate max-w-none mt-4">
            {!! $post->content !!}
        </div>
    </div>
</div>
@endsection

