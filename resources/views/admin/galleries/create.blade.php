@extends('admin.layouts.app', ['pageTitle' => 'Tambah Galeri'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Tambah Galeri</div>
    <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
</div>

<form class="mt-6 grid gap-5" method="post" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <label class="text-sm font-extrabold text-slate-800">Judul</label>
            <input name="title" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('title') }}">
            @error('title') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Kategori (opsional)</label>
                <input name="category" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('category') }}">
                @error('category') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Foto (bisa banyak)</label>
                <input name="images[]" type="file" multiple class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
                @error('images') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                @error('images.*') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Deskripsi (opsional)</label>
            <textarea name="description" rows="6" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('description') }}</textarea>
            @error('description') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="flex items-center justify-end gap-2">
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
            Simpan
        </button>
    </div>
</form>
@endsection

