<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8f2">

    <title>Masuk — Pelayanan Surat Desa Atu-Atu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f7f8f2] text-slate-800 antialiased">

    <main class="min-h-screen lg:grid lg:grid-cols-2">

        <!-- PANEL INFORMASI -->
        <section class="relative hidden min-h-screen overflow-hidden bg-[#174d3a] px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-20">

            <!-- Dekorasi latar -->
            <div class="pointer-events-none absolute -right-28 top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-16 top-36 h-56 w-56 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-white/[0.04]"></div>

            <!-- Identitas desa -->
            <a href="/" class="relative flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 10.5 12 3l9 7.5"/>
                        <path d="M5 9v11h14V9M9 20v-7h6v7"/>
                    </svg>
                </div>
                <div>
                    <p class="text-base font-bold tracking-wide">DESA ATU-ATU</p>
                    <p class="text-xs text-emerald-100">Pelayanan Surat Digital</p>
                </div>
            </a>

            <!-- Pesan utama -->
            <div class="relative my-12 max-w-lg">
                <h1 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">
                    Surat desa,
                    <span class="text-emerald-300">lebih mudah.</span>
                </h1>

                <p class="mt-4 text-sm leading-6 text-emerald-50/80">
                    Ajukan dan pantau surat secara online.
                </p>
            </div>

            <footer class="relative text-xs text-emerald-100/70">
                © {{ date('Y') }} Pemerintah Desa Atu-Atu
            </footer>
        </section>


        <!-- PANEL LOGIN -->
        <section class="flex min-h-screen flex-col px-5 py-6 sm:px-10 lg:justify-center lg:px-12 xl:px-20">

            <!-- Header untuk mobile -->
            <header class="mb-10 flex items-center gap-3 lg:hidden">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#174d3a] text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 10.5 12 3l9 7.5"/>
                        <path d="M5 9v11h14V9M9 20v-7h6v7"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-900">DESA ATU-ATU</p>
                    <p class="text-xs text-slate-500">Pelayanan Surat Digital</p>
                </div>
            </header>

            <div class="mx-auto w-full max-w-md">

                <!-- Judul form -->
                <div class="mb-8">
                    <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-[#174d3a]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M15 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                            <path d="M14 3v5h6M8 13h8M8 17h5"/>
                        </svg>
                    </div>

                    <p class="mb-2 text-sm font-semibold text-[#287354]">
                        SELAMAT DATANG
                    </p>

                    <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        Masuk ke akun Anda
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Silakan masuk untuk mengajukan surat atau melihat
                        perkembangan pelayanan surat Anda.
                    </p>
                </div>

                <!-- Notifikasi status -->
                @if (session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-semibold">Belum berhasil masuk.</p>
                        <p class="mt-1">Periksa kembali email dan kata sandi Anda.</p>
                    </div>
                @endif

                <!-- Form login -->
                {{-- <form method="POST" action="{{ route('login') }}" class="space-y-5"> --}}
                    <form method="POST" action="" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                            Alamat email
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </div>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="Contoh: nama@email.com"
                                autocomplete="username"
                                required
                                autofocus
                                aria-describedby="email-help"
                                class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-base text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#287354] focus:ring-4 focus:ring-emerald-900/10"
                            >
                        </div>

                        <p id="email-help" class="mt-2 text-xs text-slate-500">
                            Gunakan email yang terdaftar pada akun Anda.
                        </p>

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kata sandi -->
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label for="password" class="block text-sm font-semibold text-slate-700">
                                Kata sandi
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs font-semibold text-[#287354] hover:text-[#174d3a] hover:underline">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                                    <path d="M12 14v3"/>
                                </svg>
                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-16 text-base text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#287354] focus:ring-4 focus:ring-emerald-900/10"
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                aria-controls="password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-sm font-semibold text-slate-500 hover:text-[#174d3a] focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#287354]"
                            >
                                Lihat
                            </button>
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Ingat akun -->
                    <label class="flex min-h-6 cursor-pointer items-center gap-3 py-1 text-sm text-slate-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded border-slate-300 accent-[#287354] focus:ring-2 focus:ring-emerald-700"
                        >
                        Ingat saya di perangkat ini
                    </label>

                    <!-- Tombol masuk -->
                    <button
                        type="submit"
                        class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#174d3a] px-5 py-3.5 text-base font-semibold text-white shadow-sm transition hover:bg-[#103d2d] focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-800/25 active:scale-[0.99]"
                    >
                        Masuk ke akun
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </button>
                </form>

                <!-- Informasi bantuan -->
                <div class="mt-7 rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#287354]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 11v5M12 8h.01"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">
                                Belum memiliki akun?
                            </p>
                            <p class="mt-1 text-sm leading-6 text-slate-600">
                                Silakan hubungi petugas desa untuk mendapatkan
                                informasi pendaftaran akun.
                            </p>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-[#287354] hover:underline">
                                    Daftar akun
                                    <span aria-hidden="true">→</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Footer mobile -->
                <footer class="mt-10 border-t border-slate-200 pt-5 text-center text-xs leading-5 text-slate-500 lg:mt-8">
                    <p>© {{ date('Y') }} Pemerintah Desa Atu-Atu</p>
                    <p class="mt-1">Pelayanan surat yang lebih mudah dan tertata.</p>
                </footer>

            </div>
        </section>
    </main>

    <!-- Tampilkan / sembunyikan kata sandi -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            togglePassword.textContent = isHidden ? 'Sembunyi' : 'Lihat';
            togglePassword.setAttribute('aria-pressed', String(isHidden));
            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
        });
    </script>

</body>
</html>