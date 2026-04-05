@extends('admin.layouts.app', ['pageTitle' => 'Detail Pengaturan Website'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Pengaturan Website</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.site-settings.edit', $setting) }}" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">Edit</a>
        <a href="{{ route('admin.site-settings.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <div class="text-sm font-extrabold text-slate-500">Nama Sekolah</div>
            <div class="mt-1 text-xl font-extrabold text-slate-900">{{ $setting->school_name ?: '-' }}</div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Jam Operasional</div>
                <div class="mt-1 font-semibold text-slate-800">{{ $setting->operational_hours ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Alamat</div>
                <div class="mt-1 font-semibold text-slate-800 whitespace-pre-line">{{ $setting->address ?: '-' }}</div>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Telepon (tampilan)</div>
                <div class="mt-1 font-semibold text-slate-800">{{ $setting->phone_display ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">WhatsApp (digits)</div>
                <div class="mt-1 font-semibold text-slate-800">{{ $setting->whatsapp_number ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Email</div>
                <div class="mt-1 font-semibold text-slate-800">{{ $setting->email ?: '-' }}</div>
            </div>
        </div>

        <div>
            <div class="text-sm font-extrabold text-slate-500">URL Embed Maps</div>
            <div class="mt-1 text-sm font-semibold text-slate-700 break-all">{{ $setting->map_embed_url ?: '-' }}</div>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div>
            <div class="text-sm font-extrabold text-slate-500">Deskripsi Footer</div>
            <div class="mt-1 font-semibold text-slate-800 whitespace-pre-line">{{ $setting->footer_description ?: '-' }}</div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Badge Footer</div>
                <div class="mt-1 font-semibold text-slate-800">{{ $setting->footer_badge_text ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Motto Footer</div>
                <div class="mt-1 font-semibold text-slate-800">{{ $setting->footer_motto ?: '-' }}</div>
            </div>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Instagram</div>
                <div class="mt-1 text-sm font-semibold text-slate-700 break-all">{{ $setting->instagram_url ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">YouTube</div>
                <div class="mt-1 text-sm font-semibold text-slate-700 break-all">{{ $setting->youtube_url ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Facebook</div>
                <div class="mt-1 text-sm font-semibold text-slate-700 break-all">{{ $setting->facebook_url ?: '-' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

