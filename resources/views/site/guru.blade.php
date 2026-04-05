@extends('site.layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">Guru & Staf</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">Guru & Staf</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">
                Tim pendidik yang amanah, kompeten, dan siap mendampingi anak dengan keteladanan.
            </p>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse(($teachers ?? collect()) as $t)
                <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 rounded-2xl bg-slate-100 overflow-hidden flex items-center justify-center">
                            @if($t->photo)
                                <img src="{{ asset('storage/'.$t->photo) }}" alt="{{ $t->name }}" class="h-full w-full object-cover" onerror="this.remove()">
                            @endif
                            <div class="h-full w-full flex items-center justify-center text-slate-400 font-extrabold" aria-hidden="true">SDI</div>
                        </div>
                        <div class="min-w-0">
                            <div class="font-heading text-lg font-extrabold text-slate-900 truncate">{{ $t->name }}</div>
                            <div class="text-sm font-semibold text-[color:var(--sdi-green-900)]">{{ $t->position ?: ($t->subject ?: 'Guru') }}</div>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-2 text-sm text-slate-600">
                        @if($t->short_bio)
                            <div class="leading-relaxed">{{ $t->short_bio }}</div>
                        @else
                            <div class="flex items-center gap-2">
                                <span class="text-[color:var(--sdi-gold)]">✦</span>
                                <span>Berpengalaman dan sabar mendampingi anak.</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[color:var(--sdi-gold)]">✦</span>
                                <span>Fokus pembentukan adab dan karakter.</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm lg:col-span-3 text-slate-600">
                    Data guru belum tersedia. Silakan tambahkan melalui menu admin.
                </div>
            @endforelse
        </div>

        <div class="mt-10 rounded-3xl bg-[color:var(--sdi-green-900)] text-white p-7 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
            <div>
                <div class="font-heading text-xl font-extrabold">Ingin mengenal tim kami lebih dekat?</div>
                <div class="mt-1 text-white/85">Jadwalkan kunjungan sekolah atau konsultasi pendaftaran.</div>
            </div>
            <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[color:var(--sdi-gold)] text-slate-900 font-extrabold hover:brightness-95">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection

