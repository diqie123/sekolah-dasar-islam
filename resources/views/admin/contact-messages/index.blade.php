@extends('admin.layouts.app', ['pageTitle' => 'Pesan Kontak'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Pesan Kontak</div>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-5 py-3 font-extrabold">Nama</th>
                <th class="text-left px-5 py-3 font-extrabold">Email</th>
                <th class="text-left px-5 py-3 font-extrabold">Subjek</th>
                <th class="text-left px-5 py-3 font-extrabold">Status</th>
                <th class="text-right px-5 py-3 font-extrabold">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($contactMessages as $msg)
                <tr class="border-t border-slate-100">
                    <td class="px-5 py-4 font-extrabold text-slate-900">{{ $msg->name }}</td>
                    <td class="px-5 py-4 font-semibold text-slate-700">{{ $msg->email }}</td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-700">{{ $msg->subject ?: '-' }}</div>
                        <div class="text-xs font-semibold text-slate-500">{{ $msg->created_at?->format('Y-m-d H:i') }}</div>
                    </td>
                    <td class="px-5 py-4">
                        @if($msg->read_at)
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700">Dibaca</span>
                        @else
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">Baru</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.contact-messages.show', $msg) }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Buka</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t border-slate-100">
                    <td colspan="5" class="px-5 py-10 text-center text-slate-600 font-semibold">Belum ada pesan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $contactMessages->links() }}
</div>
@endsection

