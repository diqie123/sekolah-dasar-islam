@extends('admin.layouts.app', ['pageTitle' => 'Detail Galeri'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Galeri</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Judul</div>
        <div class="mt-1 text-xl font-extrabold text-slate-900">{{ $gallery->title }}</div>
        <div class="mt-2 text-sm font-semibold text-slate-600">Kategori: {{ $gallery->category ?: '-' }}</div>
        <div class="mt-3 text-sm font-semibold text-slate-700 whitespace-pre-line">{{ $gallery->description ?: '-' }}</div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between gap-4">
            <div class="text-lg font-extrabold text-slate-900">Foto</div>
            <div class="text-sm font-semibold text-slate-500">{{ $gallery->images->count() }} item</div>
        </div>

        @if($gallery->images->count() === 0)
            <div class="mt-5 text-sm font-semibold text-slate-600">Belum ada foto.</div>
        @else
            <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($gallery->images as $img)
                    <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50">
                        <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img src="{{ asset('storage/'.($img->thumbnail_path ?: $img->image_path)) }}" alt="{{ $img->alt }}" class="h-full w-full object-cover" onerror="this.remove()">
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

