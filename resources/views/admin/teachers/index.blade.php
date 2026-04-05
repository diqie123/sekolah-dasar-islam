@extends('admin.layouts.app', ['pageTitle' => 'Guru'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Guru</div>
    <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Tambah
    </a>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-5 py-3 font-extrabold">Nama</th>
                <th class="text-left px-5 py-3 font-extrabold">Posisi</th>
                <th class="text-left px-5 py-3 font-extrabold">Mapel</th>
                <th class="text-right px-5 py-3 font-extrabold">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($teachers as $teacher)
                <tr class="border-t border-slate-100">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0">
                                @if($teacher->photo)
                                    <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-full w-full object-cover" onerror="this.remove()">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-slate-900 truncate">{{ $teacher->name }}</div>
                                @if($teacher->short_bio)
                                    <div class="text-xs font-semibold text-slate-500 truncate">{{ \Illuminate\Support\Str::limit($teacher->short_bio, 80) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $teacher->position ?: '-' }}</td>
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $teacher->subject ?: '-' }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.teachers.show', $teacher) }}" class="px-3 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
                            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t border-slate-100">
                    <td colspan="4" class="px-5 py-10 text-center text-slate-600 font-semibold">Belum ada data.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $teachers->links() }}
</div>
@endsection

