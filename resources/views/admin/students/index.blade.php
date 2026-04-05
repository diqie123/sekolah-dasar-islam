@extends('admin.layouts.app', ['pageTitle' => 'Siswa'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Siswa</div>
    <a href="{{ route('admin.students.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Tambah
    </a>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-5 py-3 font-extrabold">Nama</th>
                <th class="text-left px-5 py-3 font-extrabold">Kelas</th>
                <th class="text-left px-5 py-3 font-extrabold">NIS</th>
                <th class="text-left px-5 py-3 font-extrabold">Status</th>
                <th class="text-right px-5 py-3 font-extrabold">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($students as $student)
                <tr class="border-t border-slate-100">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0">
                                @if($student->photo)
                                    <img src="{{ asset('storage/'.$student->photo) }}" alt="{{ $student->full_name }}" class="h-full w-full object-cover" onerror="this.remove()">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="font-extrabold text-slate-900 truncate">{{ $student->full_name }}</div>
                                <div class="text-xs font-semibold text-slate-500 truncate">{{ $student->gender ?: '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $student->grade ?: '-' }}</td>
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $student->nis ?: '-' }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold {{ $student->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                            {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.students.show', $student) }}" class="px-3 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
                            <a href="{{ route('admin.students.edit', $student) }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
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
    {{ $students->links() }}
</div>
@endsection

