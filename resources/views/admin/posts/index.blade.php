@php
    $typeLabels = [
        'berita' => 'Berita / Artikel',
        'pengumuman' => 'Pengumuman',
        'kegiatan' => 'Kegiatan',
        'prestasi' => 'Prestasi',
        'fasilitas' => 'Fasilitas',
        'alumni' => 'Alumni',
        'dokumen' => 'Dokumen / Download',
        'video' => 'Video',
        'slider' => 'Slider / Banner',
        'jadwal' => 'Jadwal',
    ];
    $pageTitle = $type && isset($typeLabels[$type]) ? $typeLabels[$type] : 'Konten';
@endphp
@extends('admin.layouts.app', ['pageTitle' => $pageTitle])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">{{ $pageTitle }}</div>
    <a href="{{ route('admin.posts.create', array_filter(['type' => $type])) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Tambah
    </a>
</div>

<div class="mt-4 flex flex-wrap gap-2 text-sm font-extrabold">
    <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 rounded-xl {{ $type ? 'border border-slate-200 hover:bg-slate-50' : 'bg-[#D4AF37] text-slate-900' }}">Semua</a>
    @foreach($typeLabels as $val => $label)
        <a href="{{ route('admin.posts.index', ['type' => $val]) }}" class="px-4 py-2 rounded-xl {{ $type === $val ? 'bg-[#D4AF37] text-slate-900' : 'border border-slate-200 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-5 py-3 font-extrabold">Judul</th>
                <th class="text-left px-5 py-3 font-extrabold">Jenis</th>
                <th class="text-left px-5 py-3 font-extrabold">Status</th>
                <th class="text-left px-5 py-3 font-extrabold">Publish</th>
                <th class="text-right px-5 py-3 font-extrabold">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($posts as $post)
                <tr class="border-t border-slate-100">
                    <td class="px-5 py-4">
                        <div class="font-extrabold text-slate-900">{{ $post->title }}</div>
                        <div class="text-xs font-semibold text-slate-500">{{ $post->slug }}</div>
                    </td>
                    <td class="px-5 py-4 font-semibold text-slate-700">
                        {{ $typeLabels[$post->type] ?? ($post->type ?: '-') }}
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700">{{ $post->status }}</span>
                    </td>
                    <td class="px-5 py-4 text-slate-700 font-semibold">
                        {{ $post->published_at?->format('Y-m-d H:i') ?: '-' }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.posts.show', $post) }}" class="px-3 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t border-slate-100">
                    <td colspan="5" class="px-5 py-10 text-center text-slate-600 font-semibold">Belum ada data.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $posts->links() }}
</div>
@endsection
