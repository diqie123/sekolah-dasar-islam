@extends('admin.layouts.app', ['pageTitle' => 'Edit Program'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Edit Program</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.programs.show', $program) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
        <a href="{{ route('admin.programs.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
<form id="programUpdateForm" method="post" action="{{ route('admin.programs.update', $program) }}" enctype="multipart/form-data" class="grid gap-5">
    @csrf
    @method('put')

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <label class="text-sm font-extrabold text-slate-800">Nama</label>
            <input name="name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('name', $program->name) }}">
            @error('name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Kategori (opsional)</label>
                <input name="category" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('category', $program->category) }}">
                @error('category') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Icon (opsional)</label>
                @if($program->icon_path)
                    <div class="mt-3 flex items-center gap-3">
                        <img src="{{ asset('storage/'.$program->icon_path) }}" alt="{{ $program->name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 bg-slate-100" onerror="this.remove()">
                        <div class="text-xs font-semibold text-slate-500">{{ $program->icon_path }}</div>
                    </div>
                @endif
                <input name="icon_path" type="file" class="mt-3 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
                @error('icon_path') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Deskripsi (opsional)</label>
            <textarea name="description" rows="6" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('description', $program->description) }}</textarea>
            @error('description') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>
</form>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <form method="post" action="{{ route('admin.programs.destroy', $program) }}">
        @csrf
        @method('delete')
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
            Hapus
        </button>
    </form>

    <button type="submit" form="programUpdateForm" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Simpan Perubahan
    </button>
</div>
</div>
@endsection

