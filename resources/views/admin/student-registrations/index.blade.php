@extends('admin.layouts.app', ['pageTitle' => 'Pendaftaran'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Pendaftaran</div>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-5 py-3 font-extrabold">Siswa</th>
                <th class="text-left px-5 py-3 font-extrabold">Orang Tua</th>
                <th class="text-left px-5 py-3 font-extrabold">Kelas</th>
                <th class="text-left px-5 py-3 font-extrabold">Status</th>
                <th class="text-right px-5 py-3 font-extrabold">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($studentRegistrations as $reg)
                <tr class="border-t border-slate-100">
                    <td class="px-5 py-4">
                        <div class="font-extrabold text-slate-900">{{ $reg->student_full_name }}</div>
                        <div class="text-xs font-semibold text-slate-500">{{ $reg->birth_place }}, {{ $reg->birth_date?->format('Y-m-d') }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-700">{{ $reg->parent_name }}</div>
                        <div class="text-xs font-semibold text-slate-500">{{ $reg->parent_email }}</div>
                    </td>
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $reg->target_grade }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700">{{ $reg->status }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.student-registrations.show', $reg) }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Buka</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t border-slate-100">
                    <td colspan="5" class="px-5 py-10 text-center text-slate-600 font-semibold">Belum ada pendaftaran.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $studentRegistrations->links() }}
</div>
@endsection

