@extends('admin.layouts.app', ['pageTitle' => 'Pengaturan Website'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Pengaturan Website</div>
    <a href="{{ route('admin.site-settings.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Tambah / Kelola
    </a>
</div>

<div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="text-left px-5 py-3 font-extrabold">Nama</th>
                <th class="text-left px-5 py-3 font-extrabold">Terakhir Diubah</th>
                <th class="text-right px-5 py-3 font-extrabold">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($settings as $setting)
                <tr class="border-t border-slate-100">
                    <td class="px-5 py-4">
                        <div class="font-extrabold text-slate-900">{{ $setting->school_name ?: '—' }}</div>
                        <div class="text-xs font-semibold text-slate-500">ID: {{ $setting->id }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-700">{{ optional($setting->updated_at)->format('d M Y H:i') ?: '-' }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.site-settings.show', $setting) }}" class="px-3 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
                            <a href="{{ route('admin.site-settings.edit', $setting) }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-t border-slate-100">
                    <td colspan="3" class="px-5 py-10 text-center text-slate-600 font-semibold">
                        Belum ada pengaturan. Klik “Tambah / Kelola” untuk membuatnya.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $settings->links() }}
</div>
@endsection

