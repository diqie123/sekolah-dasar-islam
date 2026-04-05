@extends('admin.layouts.app', ['pageTitle' => 'Detail Program'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Program</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.programs.edit', $program) }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.programs.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Nama</div>
        <div class="mt-1 text-xl font-extrabold text-slate-900">{{ $program->name }}</div>
        <div class="mt-2 text-sm font-semibold text-slate-600">Kategori: {{ $program->category ?: '-' }}</div>
    </div>

    @if($program->icon_path)
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <div class="text-sm font-extrabold text-slate-500">Icon</div>
            <div class="mt-4">
                <img src="{{ asset('storage/'.$program->icon_path) }}" alt="{{ $program->name }}" class="h-24 w-24 rounded-2xl object-cover border border-slate-200 bg-slate-100" onerror="this.remove()">
            </div>
        </div>
    @endif

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="text-sm font-extrabold text-slate-500">Deskripsi</div>
        <div class="mt-3 text-sm font-semibold text-slate-700 whitespace-pre-line">{{ $program->description ?: '-' }}</div>
    </div>
</div>
@endsection

