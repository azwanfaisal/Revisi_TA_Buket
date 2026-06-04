<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - Moysbouquet</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        @keyframes float-delay {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        @keyframes float-slow {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animate-float-delay {
            animation: float-delay 4s ease-in-out infinite;
        }

        .animate-float-slow {
            animation: float-slow 5s ease-in-out infinite;
        }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen flex">

        {{-- LEFT SIDE - BRANDING SECTION --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-emerald-700 to-teal-800 relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" viewBox="0 0 800 800" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="400" cy="400" r="350" fill="none" stroke="white" stroke-width="2" />
                    <circle cx="400" cy="400" r="250" fill="none" stroke="white" stroke-width="2" />
                    <circle cx="400" cy="400" r="150" fill="none" stroke="white" stroke-width="2" />
                    <circle cx="400" cy="400" r="50" fill="white" opacity="0.3" />
                    <path d="M400 50 L400 750 M50 400 L750 400" stroke="white" stroke-width="2" />
                </svg>
            </div>

            <!-- Floating Decorations -->
            <div class="absolute top-20 left-10 text-6xl animate-float">🌸</div>
            <div class="absolute bottom-20 right-10 text-5xl animate-float-delay">💐</div>
            <div class="absolute top-1/3 right-1/4 text-4xl animate-float-slow">🌻</div>
            <div class="absolute bottom-1/3 left-1/5 text-3xl animate-float">🌿</div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col justify-center items-center text-white p-12 text-center w-full">
                <div class="mb-8">
                    <div
                        class="w-28 h-28 bg-white/20 rounded-3xl flex items-center justify-center mx-auto backdrop-blur-sm shadow-xl border border-white/30 overflow-hidden">
                        <img src="{{ asset('images/logooo.png') }}" alt="Moysbouquet Logo"
                            class="w-24 h-24 object-cover rounded-full">
                    </div>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight">Moysbouquet</h1>
                <p class="text-emerald-100 text-lg mb-8">Buket Cantik untuk Momen Spesialmu</p>

                <div class="space-y-3 text-left mb-10">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span>⭐ 500+ Pelanggan Puas</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span>🎨 Custom Sesuai Keinginan</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span>🚚 Pengiriman Cepat & Aman</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span>💐 Buket Fresh & Elegan</span>
                    </div>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-5 max-w-sm mx-auto border border-white/20">
                    <div class="flex gap-1 text-yellow-300 text-sm mb-2">★★★★★</div>
                    <p class="text-sm text-emerald-50 italic">"Buketnya cantik banget! Sesuai dengan request. Makasih
                        Moysbouquet!"</p>
                    <p class="text-xs text-emerald-200 mt-3">— Rina, Pelanggan Setia</p>
                </div>
            </div>
        </div>

        {{-- RIGHT SIDE - REGISTER FORM --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-8 lg:p-12 bg-white overflow-y-auto">
            <div class="w-full max-w-md">

                {{-- Mobile Logo --}}
                <div class="lg:hidden text-center mb-8">
                    <div
                        class="w-16 h-16 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl flex items-center justify-center mx-auto shadow-lg mb-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Moysbouquet</h2>
                    <p class="text-gray-500 text-sm mt-1">Buat akun baru Anda</p>
                </div>

                {{-- Error Messages dalam Bahasa Indonesia --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-red-800">Gagal mendaftar!</p>
                                @foreach ($errors->all() as $error)
                                    <p class="text-xs text-red-600 mt-1">
                                        @if(str_contains($error, 'The name field is required.'))
                                            Nama lengkap wajib diisi.
                                        @elseif(str_contains($error, 'The email field is required.'))
                                            Email wajib diisi.
                                        @elseif(str_contains($error, 'The password field is required.'))
                                            Password wajib diisi.
                                        @elseif(str_contains($error, 'The email has already been taken.'))
                                            Email sudah terdaftar. Silakan gunakan email lain.
                                        @elseif(str_contains($error, 'The password confirmation does not match.'))
                                            Konfirmasi password tidak cocok.
                                        @elseif(str_contains($error, 'The email must be a valid email address.'))
                                            Format email tidak valid.
                                        @elseif(str_contains($error, 'The password must be at least 8 characters.'))
                                            Password minimal harus 8 karakter.
                                        @elseif(str_contains($error, 'The name must be at least 3 characters.'))
                                            Nama lengkap minimal 3 karakter.
                                        @else
                                            {{ $error }}
                                        @endif
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Register Card --}}
                <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8">

                    <div class="hidden lg:block text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Buat Akun</h2>
                        <h2 class="text-2xl font-bold text-gray-800 mb-1">Baru</h2>
                        <p class="text-gray-500 text-sm">Daftar untuk bergabung dengan Moysbouquet</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        {{-- Name --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <input id="name" type="text" name="name" value="{{ old('name') }}"
                                    class="block w-full pl-10 pr-3 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 placeholder:text-gray-400"
                                    placeholder="Masukkan nama lengkap" required autofocus />
                            </div>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                        </path>
                                    </svg>
                                </div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    class="block w-full pl-10 pr-3 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 placeholder:text-gray-400"
                                    placeholder="nama@example.com" required />
                            </div>
                        </div>

                        {{-- Password --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi <span class="text-red-500">*</span></label>
                            <div class="relative" x-data="{ show: false }">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </div>
                                <input :type="show ? 'text' : 'password'" id="password" name="password"
                                    class="block w-full pl-10 pr-10 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 placeholder:text-gray-400"
                                    placeholder="Minimal 8 karakter" required />
                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <svg x-show="!show" class="h-5 w-5 text-gray-400 hover:text-gray-600 transition"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    <svg x-show="show" class="h-5 w-5 text-gray-400 hover:text-gray-600 transition"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">Minimal 8 karakter</p>
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </div>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                    class="block w-full pl-10 pr-3 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 transition-all duration-200 placeholder:text-gray-400"
                                    placeholder="Masukkan password lagi" required />
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                            class="w-full py-3 rounded-xl text-white font-semibold bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 mt-4">
                            Daftar Sekarang
                        </button>
                    </form>

                    {{-- Login Link --}}
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}"
                                class="font-medium text-emerald-600 hover:text-emerald-500 transition">
                                Masuk di sini
                            </a>
                        </p>
                    </div>

                    {{-- Divider --}}
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-3 bg-white text-gray-400">atau</span>
                        </div>
                    </div>

                    {{-- Guest Button --}}
                    <a href="{{ route('welcome') }}"
                        class="flex items-center justify-center gap-2 w-full py-3 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>