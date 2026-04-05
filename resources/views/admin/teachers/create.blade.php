@extends('admin.layouts.app', ['pageTitle' => 'Tambah Guru'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Tambah Guru</div>
    <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
</div>

<form class="mt-6 grid gap-5" method="post" action="{{ route('admin.teachers.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <label class="text-sm font-extrabold text-slate-800">Nama</label>
            <input name="name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('name') }}">
            @error('name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Posisi (opsional)</label>
                <input name="position" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('position') }}">
                @error('position') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Mapel (opsional)</label>
                <input name="subject" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('subject') }}">
                @error('subject') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Foto (opsional)</label>
            <input name="photo" type="file" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
            @error('photo') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Bio Singkat (opsional)</label>
            <textarea name="short_bio" rows="5" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('short_bio') }}</textarea>
            @error('short_bio') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="flex items-center justify-end gap-2">
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
            Simpan
        </button>
    </div>
</form>
@endsection

