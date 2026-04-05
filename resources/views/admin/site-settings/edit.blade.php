@extends('admin.layouts.app', ['pageTitle' => 'Edit Pengaturan Website'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Edit Pengaturan Website</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.site-settings.show', $setting) }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Lihat</a>
        <a href="{{ route('admin.site-settings.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
<form id="siteSettingUpdateForm" method="post" action="{{ route('admin.site-settings.update', $setting) }}" class="grid gap-5" enctype="multipart/form-data">
    @csrf
    @method('put')

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Foto Sekolah (opsional)</label>
                @if($setting->school_photo)
                    <div class="mt-3 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                        <img src="{{ asset('storage/'.$setting->school_photo) }}" alt="{{ $setting->school_photo_alt ?: ($setting->school_name ?: 'Foto Sekolah') }}" class="w-full h-auto object-cover" onerror="this.remove()">
                    </div>
                @endif
                <input name="school_photo" type="file" class="mt-3 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" accept="image/*">
                @error('school_photo') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div class="grid gap-4">
                <div>
                    <label class="text-sm font-extrabold text-slate-800">Alt Foto Sekolah (opsional)</label>
                    <input name="school_photo_alt" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('school_photo_alt', $setting->school_photo_alt) }}">
                    @error('school_photo_alt') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold text-slate-800">Kepala Sekolah (opsional)</label>
                    <select name="headmaster_teacher_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">
                        <option value="">- Pilih -</option>
                        @foreach(($teachers ?? collect()) as $t)
                            <option value="{{ $t->id }}" @selected((string) old('headmaster_teacher_id', $setting->headmaster_teacher_id) === (string) $t->id)>
                                {{ $t->name }}{{ $t->position ? ' — '.$t->position : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('headmaster_teacher_id') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Nama Sekolah</label>
                <input name="school_name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('school_name', $setting->school_name) }}">
                @error('school_name') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Jam Operasional</label>
                <input name="operational_hours" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('operational_hours', $setting->operational_hours) }}">
                @error('operational_hours') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">Alamat</label>
            <textarea name="address" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('address', $setting->address) }}</textarea>
            @error('address') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Tampilan Telepon</label>
                <input name="phone_display" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('phone_display', $setting->phone_display) }}">
                @error('phone_display') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Nomor WhatsApp (digits)</label>
                <input name="whatsapp_number" type="text" inputmode="numeric" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}">
                @error('whatsapp_number') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Email</label>
                <input name="email" type="email" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('email', $setting->email) }}">
                @error('email') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>

        <div>
            <label class="text-sm font-extrabold text-slate-800">URL Embed Google Maps</label>
            <input name="map_embed_url" type="url" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('map_embed_url', $setting->map_embed_url) }}">
            @error('map_embed_url') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 grid gap-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Deskripsi Footer</label>
                <textarea name="footer_description" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold">{{ old('footer_description', $setting->footer_description) }}</textarea>
                @error('footer_description') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div class="grid gap-4">
                <div>
                    <label class="text-sm font-extrabold text-slate-800">Badge Footer</label>
                    <input name="footer_badge_text" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('footer_badge_text', $setting->footer_badge_text) }}">
                    @error('footer_badge_text') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold text-slate-800">Motto Footer</label>
                    <input name="footer_motto" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('footer_motto', $setting->footer_motto) }}">
                    @error('footer_motto') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="text-sm font-extrabold text-slate-800">Instagram URL</label>
                <input name="instagram_url" type="url" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('instagram_url', $setting->instagram_url) }}">
                @error('instagram_url') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">YouTube URL</label>
                <input name="youtube_url" type="url" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('youtube_url', $setting->youtube_url) }}">
                @error('youtube_url') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="text-sm font-extrabold text-slate-800">Facebook URL</label>
                <input name="facebook_url" type="url" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 font-semibold" value="{{ old('facebook_url', $setting->facebook_url) }}">
                @error('facebook_url') <div class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</form>

<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
    <form method="post" action="{{ route('admin.site-settings.destroy', $setting) }}">
        @csrf
        @method('delete')
        <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
            Hapus
        </button>
    </form>

    <button type="submit" form="siteSettingUpdateForm" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-900 text-white font-extrabold hover:bg-slate-800">
        Simpan Perubahan
    </button>
</div>
</div>
@endsection
