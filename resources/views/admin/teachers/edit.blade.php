@extends('admin.layouts.app', ['pageTitle' => 'Edit Guru'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Edit Guru</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.teachers.show', $teacher) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
        <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
<form id="teacherUpdateForm" method="post" action="{{ route('admin.teachers.update', $teacher) }}" enctype="multipart/form-data" class="grid gap-5">
    @csrf
    @method('put')

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <label class="text-sm font-extrabold text-slate-800">Nama</label>
            <input name="name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('name', $teacher->name) }}">
            @error('name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Posisi (opsional)</label>
                <input name="position" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('position', $teacher->position) }}">
                @error('position') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Mapel (opsional)</label>
                <input name="subject" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('subject', $teacher->subject) }}">
                @error('subject') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Foto (opsional)</label>
            @if($teacher->photo)
                <div class="mt-3 flex items-center gap-3">
                    <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-16 w-16 rounded-2xl object-cover border border-slate-200 bg-slate-100" onerror="this.remove()">
                    <div class="text-xs font-semibold text-slate-500">{{ $teacher->photo }}</div>
                </div>
            @endif
            <input name="photo" type="file" class="mt-3 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
            @error('photo') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Bio Singkat (opsional)</label>
            <textarea name="short_bio" rows="5" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('short_bio', $teacher->short_bio) }}</textarea>
            @error('short_bio') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>
</form>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <form method="post" action="{{ route('admin.teachers.destroy', $teacher) }}">
        @csrf
        @method('delete')
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
            Hapus
        </button>
    </form>

    <button type="submit" form="teacherUpdateForm" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Simpan Perubahan
    </button>
</div>
</div>
@endsection

