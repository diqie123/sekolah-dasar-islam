@extends('admin.layouts.app', ['pageTitle' => 'Detail Siswa'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Siswa</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.students.edit', $student) }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.students.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-start gap-5">
            <div class="h-24 w-24 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0">
                @if($student->photo)
                    <img src="{{ asset('storage/'.$student->photo) }}" alt="{{ $student->full_name }}" class="h-full w-full object-cover" onerror="this.remove()">
                @endif
            </div>
            <div class="min-w-0">
                <div class="text-xl font-extrabold text-slate-900">{{ $student->full_name }}</div>
                <div class="mt-2 text-sm font-semibold text-slate-600">Kelas: {{ $student->grade ?: '-' }}</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">NIS: {{ $student->nis ?: '-' }}</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">Jenis Kelamin: {{ $student->gender ?: '-' }}</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">Tanggal Lahir: {{ $student->birth_date?->format('Y-m-d') ?: '-' }}</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">Status: {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</div>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Orang Tua & Alamat</div>
        <div class="mt-3 grid gap-2 text-sm font-semibold text-slate-700">
            <div>Nama Orang Tua: {{ $student->parent_name ?: '-' }}</div>
            <div>Telepon Orang Tua: {{ $student->parent_phone ?: '-' }}</div>
            <div class="whitespace-pre-line">Alamat: {{ $student->address ?: '-' }}</div>
        </div>
    </div>
</div>
@endsection

