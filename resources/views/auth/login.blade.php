@extends('site.layouts.app', ['title' => 'Login Admin'])

@section('content')
    <section class="bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
            <div class="grid gap-6 lg:gap-10 lg:grid-cols-2 items-start">
                <div class="rounded-3xl border border-slate-200 bg-white p-7 sm:p-8">
                    <div class="inline-flex items-center gap-2 rounded-2xl bg-[color:var(--sdi-green-900)]/5 px-4 py-2 text-sm font-extrabold text-[color:var(--sdi-green-900)]">
                        <span class="h-2 w-2 rounded-full bg-[color:var(--sdi-gold)]"></span>
                        <span>Area Admin</span>
                    </div>

                    <h1 class="mt-4 font-heading text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                        Masuk Panel Admin
                    </h1>
                    <p class="mt-3 text-slate-600 font-semibold leading-relaxed">
                        Gunakan akun admin untuk mengelola berita, galeri, guru & staf, program, pendaftaran siswa, dan pesan kontak.
                    </p>

                    <div class="mt-6 grid gap-3 text-sm font-semibold text-slate-700">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 h-6 w-6 rounded-xl bg-[color:var(--sdi-gold)]/20 text-[color:var(--sdi-green-900)] flex items-center justify-center font-extrabold">1</span>
                            <div>Masukkan email dan password akun admin.</div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 h-6 w-6 rounded-xl bg-[color:var(--sdi-gold)]/20 text-[color:var(--sdi-green-900)] flex items-center justify-center font-extrabold">2</span>
                            <div>Setelah berhasil, admin akan diarahkan ke dashboard.</div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 h-6 w-6 rounded-xl bg-[color:var(--sdi-gold)]/20 text-[color:var(--sdi-green-900)] flex items-center justify-center font-extrabold">3</span>
                            <div>Jika belum punya akun, buat dari database seeder atau minta admin sistem.</div>
                        </div>
                    </div>

                    @if (app()->environment('local'))
                        <div class="mt-7 rounded-2xl border border-[color:var(--sdi-gold)]/40 bg-[color:var(--sdi-gold)]/10 p-5">
                            <div class="text-sm font-extrabold text-slate-900">Akun demo (hanya tampil di local)</div>
                            <div class="mt-2 grid gap-1 text-sm font-semibold text-slate-700">
                                <div>Email: <span class="font-extrabold">admin@example.com</span></div>
                                <div>Password: <span class="font-extrabold">password</span></div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-7 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div class="font-heading text-xl font-extrabold text-slate-900">Login</div>
                        <a href="{{ route('home') }}" class="text-sm font-extrabold text-[color:var(--sdi-green-900)] hover:underline">
                            Kembali ke website
                        </a>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-4">
                        @csrf

                        <div>
                            <label for="email" class="text-sm font-extrabold text-slate-700">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm outline-none focus:border-[color:var(--sdi-green-900)] focus:ring-2 focus:ring-[color:var(--sdi-green-200)]"
                            />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <label for="password" class="text-sm font-extrabold text-slate-700">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-sm outline-none focus:border-[color:var(--sdi-green-900)] focus:ring-2 focus:ring-[color:var(--sdi-green-200)]"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <input
                                    id="remember_me"
                                    name="remember"
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-slate-300 text-[color:var(--sdi-green-900)] focus:ring-[color:var(--sdi-green-200)]"
                                />
                                <span>Ingat saya</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-extrabold text-[color:var(--sdi-green-900)] hover:underline">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <button
                            type="submit"
                            class="mt-2 inline-flex items-center justify-center w-full px-5 py-3 rounded-2xl bg-[color:var(--sdi-green-900)] text-white font-extrabold shadow-sm hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-[color:var(--sdi-gold)] focus:ring-offset-2"
                        >
                            Masuk
                        </button>

                        <div class="text-center text-sm font-semibold text-slate-600">
                            Butuh akses? Hubungi admin sekolah untuk dibuatkan akun.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
