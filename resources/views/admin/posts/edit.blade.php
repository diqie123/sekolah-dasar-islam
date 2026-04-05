@php
    $typeLabels = [
        'berita' => 'Berita / Artikel',
        'pengumuman' => 'Pengumuman',
        'kegiatan' => 'Kegiatan',
        'prestasi' => 'Prestasi',
        'fasilitas' => 'Fasilitas',
        'alumni' => 'Alumni',
        'dokumen' => 'Dokumen / Download',
        'video' => 'Video',
        'slider' => 'Slider / Banner',
        'jadwal' => 'Jadwal',
    ];
    $postType = old('type', $post->type ?? 'berita');
    $postTypeLabel = $typeLabels[$postType] ?? 'Konten';
@endphp
@extends('admin.layouts.app', ['pageTitle' => 'Edit '.$postTypeLabel])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Edit {{ $postTypeLabel }}</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.posts.show', $post) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
        <a href="{{ route('admin.posts.index', array_filter(['type' => $postType])) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
<form id="postUpdateForm" method="post" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="grid gap-5">
    @csrf
    @method('put')

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <label class="text-sm font-extrabold text-slate-800">Jenis</label>
            <select name="type" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">
                @foreach($typeLabels as $val => $label)
                    <option value="{{ $val }}" @selected(old('type', $post->type) === $val)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Judul</label>
            <input name="title" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('title', $post->title) }}">
            @error('title') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Slug (opsional)</label>
            <input name="slug" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('slug', $post->slug) }}">
            @error('slug') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Ringkasan (opsional)</label>
            <textarea name="excerpt" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Status</label>
                <select name="status" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">
                    @foreach(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $post->status) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-extrabold text-slate-800">Published At (opsional)</label>
                <input name="published_at" type="datetime-local" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('published_at', $post->published_at?->format('Y-m-d\\TH:i')) }}">
                @error('published_at') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Tanggal (opsional)</label>
                <input name="event_date" type="date" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('event_date', $post->event_date?->format('Y-m-d')) }}">
                @error('event_date') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Lokasi (opsional)</label>
                <input name="location" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('location', $post->location) }}">
                @error('location') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">URL (opsional)</label>
                <input name="external_url" type="url" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('external_url', $post->external_url) }}">
                @error('external_url') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Urutan (opsional)</label>
                <input name="sort_order" type="number" min="0" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('sort_order', $post->sort_order ?? 0) }}">
                @error('sort_order') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Featured Image (opsional)</label>
            @if($post->featured_image)
                <div class="mt-3 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                    <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto object-cover" onerror="this.remove()">
                </div>
            @endif
            <input name="featured_image" type="file" class="mt-3 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
            @error('featured_image') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Lampiran File (opsional)</label>
            @if($post->attachment_path)
                <div class="mt-3 text-sm font-semibold">
                    <a class="text-[#1E5631] hover:underline" href="{{ asset('storage/'.$post->attachment_path) }}" target="_blank" rel="noopener">Lihat lampiran</a>
                </div>
            @endif
            <input name="attachment" type="file" class="mt-3 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">
            @error('attachment') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Konten</label>
            <textarea name="content" rows="10" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('content', $post->content) }}</textarea>
            @error('content') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>

</form>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <form method="post" action="{{ route('admin.posts.destroy', $post) }}">
        @csrf
        @method('delete')
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
            Hapus
        </button>
    </form>

    <button type="submit" form="postUpdateForm" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Simpan Perubahan
    </button>
</div>
</div>
@endsection
