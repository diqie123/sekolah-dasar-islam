@extends('admin.layouts.app', ['pageTitle' => 'Detail Pesan'])

@section('content')
<div class="flex items-center justify-between gap-4">
    <div class="text-2xl font-extrabold text-slate-900">Detail Pesan</div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.contact-messages.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 font-extrabold hover:bg-slate-50">Kembali</a>
    </div>
</div>

<div class="mt-6 grid gap-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <div class="text-sm font-extrabold text-slate-500">Nama</div>
                <div class="mt-1 font-extrabold text-slate-900">{{ $contactMessage->name }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Email</div>
                <div class="mt-1 font-extrabold text-slate-900">{{ $contactMessage->email }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Telepon</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $contactMessage->phone ?: '-' }}</div>
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-500">Subjek</div>
                <div class="mt-1 font-semibold text-slate-700">{{ $contactMessage->subject ?: '-' }}</div>
            </div>
        </div>

        <div class="mt-5">
            <div class="text-sm font-extrabold text-slate-500">Pesan</div>
            <div class="mt-2 font-semibold text-slate-700 whitespace-pre-line">{{ $contactMessage->message }}</div>
        </div>
    </div>

    <div class="flex items-center justify-between gap-3">
        <form method="post" action="{{ route('admin.contact-messages.destroy', $contactMessage) }}">
            @csrf
            @method('delete')
            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 rounded-2xl border border-red-200 bg-white text-red-700 font-extrabold hover:bg-red-50">
                Hapus
            </button>
        </form>

        <div class="text-sm font-semibold text-slate-500">
            Diterima: {{ $contactMessage->created_at?->format('Y-m-d H:i') }}
            @if($contactMessage->read_at)
                · Dibaca: {{ $contactMessage->read_at?->format('Y-m-d H:i') }}
            @endif
        </div>
    </div>
</div>
@endsection

