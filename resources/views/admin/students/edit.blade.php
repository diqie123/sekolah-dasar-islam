@extends('admin.layouts.app', ['pageTitle' => 'Edit Siswa'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Edit Siswa</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.students.show', $student) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
        <a href="{{ route('admin.students.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
<form id="studentUpdateForm" method="post" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data" class="grid gap-5">
    @csrf
    @method('put')

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Nama Lengkap</label>
                <input name="full_name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('full_name', $student->full_name) }}">
                @error('full_name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">NIS (opsional)</label>
                <input name="nis" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('nis', $student->nis) }}">
                @error('nis') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Jenis Kelamin (opsional)</label>
                <select name="gender" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">
                    <option value="">-</option>
                    <option value="Laki-laki" @selected(old('gender', $student->gender) === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('gender', $student->gender) === 'Perempuan')>Perempuan</option>
                </select>
                @error('gender') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Tanggal Lahir (opsional)</label>
                <input name="birth_date" type="date" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}">
                @error('birth_date') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Kelas (opsional)</label>
                <input name="grade" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('grade', $student->grade) }}">
                @error('grade') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input id="isActive" name="is_active" type="checkbox" value="1" class="h-5 w-5 rounded border-slate-300" @checked(old('is_active', $student->is_active))>
            <label for="isActive" class="text-sm font-extrabold text-slate-800">Aktif</label>
            @error('is_active') <div class="text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Foto (opsional)</label>
            @if($student->photo)
                <div class="mt-3 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                    <img src="{{ asset('storage/'.$student->photo) }}" alt="{{ $student->full_name }}" class="w-full h-auto object-cover" onerror="this.remove()">
                </div>
            @endif
            <input name="photo" type="file" class="mt-3 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
            @error('photo') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Nama Orang Tua (opsional)</label>
                <input name="parent_name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('parent_name', $student->parent_name) }}">
                @error('parent_name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Telepon Orang Tua (opsional)</label>
                <input name="parent_phone" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('parent_phone', $student->parent_phone) }}">
                @error('parent_phone') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Alamat (opsional)</label>
            <textarea name="address" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('address', $student->address) }}</textarea>
            @error('address') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>
</form>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <form method="post" action="{{ route('admin.students.destroy', $student) }}">
        @csrf
        @method('delete')
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
            Hapus
        </button>
    </form>

    <button type="submit" form="studentUpdateForm" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Simpan Perubahan
    </button>
</div>
</div>
@endsection

