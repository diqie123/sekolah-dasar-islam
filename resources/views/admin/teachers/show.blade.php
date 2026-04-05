@extends('admin.layouts.app', ['pageTitle' => 'Detail Guru'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Guru</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-start gap-5">
            <div class="h-24 w-24 rounded-3xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0">
                @if($teacher->photo)
                    <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-full w-full object-cover" onerror="this.remove()">
                @endif
            </div>
            <div class="min-w-0">
                <div class="text-xl font-extrabold text-slate-900">{{ $teacher->name }}</div>
                <div class="mt-2 text-sm font-semibold text-slate-600">Posisi: {{ $teacher->position ?: '-' }}</div>
                <div class="mt-1 text-sm font-semibold text-slate-600">Mapel: {{ $teacher->subject ?: '-' }}</div>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Bio Singkat</div>
        <div class="mt-3 text-sm font-semibold text-slate-700 whitespace-pre-line">{{ $teacher->short_bio ?: '-' }}</div>
    </div>
</div>
@endsection

