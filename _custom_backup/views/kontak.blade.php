@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-br from-emerald-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <nav class="text-sm font-semibold text-slate-600">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:text-slate-900" href="{{ route('home') }}">Home</a></li>
                <li class="text-slate-400">/</li>
                <li class="text-[color:var(--sdi-green-900)]">Kontak & Pendaftaran</li>
            </ol>
        </nav>
        <div class="mt-4">
            <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">Kontak & Pendaftaran</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">
                Silakan hubungi kami untuk konsultasi, kunjungan sekolah, atau pendaftaran siswa baru.
            </p>
        </div>
    </div>
</section>

<section class="py-14 sm:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                    <div class="font-heading text-xl font-extrabold text-slate-900">Kontak Sekolah</div>
                    <div class="mt-5 grid gap-4 text-sm text-slate-700">
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5">
                            <div class="text-xs font-extrabold text-[color:var(--sdi-green-900)]">Alamat</div>
                            <div class="mt-1 font-semibold text-slate-800">
                                Jl. Pendidikan Islami No. 1, Kecamatan Amanah, Kota Sejahtera
                            </div>
                        </div>
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5">
                            <div class="text-xs font-extrabold text-[color:var(--sdi-green-900)]">Telepon / WhatsApp</div>
                            <div class="mt-1 font-semibold text-slate-800">
                                <a class="hover:underline" href="tel:+6281200000000">+62 812-0000-0000</a>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5">
                            <div class="text-xs font-extrabold text-[color:var(--sdi-green-900)]">Email</div>
                            <div class="mt-1 font-semibold text-slate-800">
                                <a class="hover:underline" href="mailto:info@sdislam.sch.id">info@sdislam.sch.id</a>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-[color:var(--sdi-green-900)] text-white p-5">
                            <div class="font-heading font-extrabold">Jam Operasional</div>
                            <div class="mt-2 text-white/85 font-semibold">Senin–Jumat: 07.00–15.00</div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                    <div class="font-heading text-xl font-extrabold text-slate-900">Lokasi</div>
                    <p class="mt-2 text-slate-600 text-sm">Ganti iframe ini dengan lokasi Google Maps sekolah Anda.</p>
                    <div class="mt-4 rounded-2xl overflow-hidden border border-slate-100 bg-slate-50 aspect-[16/10]">
                        <iframe
                            title="Peta Sekolah"
                            class="w-full h-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q=Jakarta&output=embed">
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                    <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-[color:var(--sdi-green-900)]">
                        <span class="text-[color:var(--sdi-gold)]">✦</span>
                        <span>Form Kontak</span>
                    </div>
                    <form class="mt-6 grid gap-4" action="#" method="post">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-extrabold text-slate-800">Nama</label>
                                <input name="nama" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="Nama lengkap">
                            </div>
                            <div>
                                <label class="text-sm font-extrabold text-slate-800">Email</label>
                                <input name="email" type="email" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="nama@email.com">
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-extrabold text-slate-800">Telepon</label>
                            <input name="telepon" type="tel" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="+62...">
                        </div>
                        <div>
                            <label class="text-sm font-extrabold text-slate-800">Pesan</label>
                            <textarea name="pesan" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="Tuliskan pertanyaan Anda..."></textarea>
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[color:var(--sdi-green-900)] text-white font-extrabold hover:brightness-95">
                                Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>

                <div id="pendaftaran" class="mt-8 rounded-3xl border border-slate-100 bg-white p-7 shadow-sm">
                    <div class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-sm font-bold text-[color:var(--sdi-green-900)]">
                        <span class="text-[color:var(--sdi-gold)]">✦</span>
                        <span>Form Pendaftaran</span>
                    </div>
                    <p class="mt-4 text-slate-600 text-sm">
                        Form ini adalah contoh sederhana. Anda dapat menghubungkannya ke controller untuk menyimpan data pendaftaran.
                    </p>
                    <form class="mt-6 grid gap-4" action="#" method="post">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-extrabold text-slate-800">Nama Orang Tua</label>
                                <input name="nama_ortu" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="Nama ayah/ibu">
                            </div>
                            <div>
                                <label class="text-sm font-extrabold text-slate-800">Nama Calon Siswa</label>
                                <input name="nama_siswa" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="Nama anak">
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm font-extrabold text-slate-800">Email</label>
                                <input name="email" type="email" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="nama@email.com">
                            </div>
                            <div>
                                <label class="text-sm font-extrabold text-slate-800">Telepon</label>
                                <input name="telepon" type="tel" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="+62...">
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-extrabold text-slate-800">Kelas yang Ditujui</label>
                            <select name="kelas" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300">
                                <option value="">Pilih kelas</option>
                                <option value="1">Kelas 1</option>
                                <option value="2">Kelas 2</option>
                                <option value="3">Kelas 3</option>
                                <option value="4">Kelas 4</option>
                                <option value="5">Kelas 5</option>
                                <option value="6">Kelas 6</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-extrabold text-slate-800">Pesan</label>
                            <textarea name="pesan" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-300" placeholder="Catatan tambahan..."></textarea>
                        </div>
                        <div class="pt-2 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                            <button type="submit" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[color:var(--sdi-gold)] text-slate-900 font-extrabold hover:brightness-95">
                                Kirim Pendaftaran
                            </button>
                            <a href="tel:+6281200000000" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl border border-slate-200 font-extrabold text-slate-800 hover:bg-slate-50">
                                Konsultasi via Telepon
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
