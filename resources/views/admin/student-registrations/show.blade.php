@extends('admin.layouts.app', ['pageTitle' => 'Detail Pendaftaran'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Pendaftaran</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.student-registrations.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Nama Siswa</div>
                <div class="mt-1 font-extrabold text-slate-900">{{ $studentRegistration->student_full_name }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Nama Panggilan</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->student_nick_name ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Tempat Lahir</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->birth_place }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Tanggal Lahir</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->birth_date?->format('Y-m-d') }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Jenis Kelamin</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->gender }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Kelas Tujuan</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->target_grade }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Status</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->status }}</div>
            </div>
        </div>

        <div class="mt-5">
            <div class="text-sm font-extrabold text-slate-500">Alamat</div>
            <div class="mt-2 font-semibold text-slate-700 whitespace-pre-line">{{ $studentRegistration->address }}</div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-lg font-extrabold text-slate-900">Orang Tua</div>
        <div class="mt-4 grid sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Nama</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->parent_name }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Email</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->parent_email }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Telepon</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $studentRegistration->phone }}</div>
            </div>
        </div>

        <div class="mt-5">
            <div class="text-sm font-extrabold text-slate-500">Pesan (opsional)</div>
            <div class="mt-2 font-semibold text-slate-700 whitespace-pre-line">{{ $studentRegistration->message ?: '-' }}</div>
        </div>
    </div>

    <div class="flex items-center justify-between gap-3">
        <form method="post" action="{{ route('admin.student-registrations.destroy', $studentRegistration) }}">
            @csrf
            @method('delete')
            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
                Hapus
            </button>
        </form>

        <div class="text-sm font-semibold text-slate-500">
            Diterima: {{ $studentRegistration->created_at?->format('Y-m-d H:i') }}
        </div>
    </div>
</div>
@endsection

