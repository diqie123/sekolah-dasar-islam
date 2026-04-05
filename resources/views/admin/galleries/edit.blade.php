@extends('admin.layouts.app', ['pageTitle' => 'Edit Galeri'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Edit Galeri</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.galleries.show', $gallery) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
        <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
<form id="galleryUpdateForm" method="post" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="grid gap-5">
    @csrf
    @method('put')

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <label class="text-sm font-extrabold text-slate-800">Judul</label>
            <input name="title" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('title', $gallery->title) }}">
            @error('title') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Kategori (opsional)</label>
                <input name="category" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('category', $gallery->category) }}">
                @error('category') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Tambah Foto (bisa banyak)</label>
                <input name="images[]" type="file" multiple class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
                @error('images') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                @error('images.*') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Deskripsi (opsional)</label>
            <textarea name="description" rows="6" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('description', $gallery->description) }}</textarea>
            @error('description') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>
</form>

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
                    <div class="p-3 flex items-center justify-between gap-2">
                        <div class="text-xs font-semibold text-slate-500 truncate">#{{ $img->id }}</div>
                        <form method="post" action="{{ route('admin.gallery-images.destroy', $img) }}">
                            @csrf
                            @method('delete')
                            <button type="submit" class="px-3 py-1.5 rounded-xl border border-red-200 bg-white text-red-700 text-xs font-extrabold hover:bg-red-50">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <form method="post" action="{{ route('admin.galleries.destroy', $gallery) }}">
        @csrf
        @method('delete')
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
            Hapus Galeri
        </button>
    </form>

    <button type="submit" form="galleryUpdateForm" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Simpan Perubahan
    </button>
</div>
</div>
@endsection

