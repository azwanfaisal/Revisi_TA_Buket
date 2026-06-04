<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moysbouquet - Buket Cantik untuk Momen Spesialmu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .service-card {
            transition: all 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-stone-50 via-white to-stone-100 text-gray-800">

    @include('layouts.navigation')

    <main>
        {{-- HERO SECTION --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 py-16 md:py-24 lg:py-32 grid md:grid-cols-2 gap-12 items-center">
            <div class="animate-fadeInUp">
                @auth
                    @if (Auth::user()->role === 'pelanggan')
                        <div
                            class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-medium mb-6">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Hai {{ Auth::user()->name }}, selamat datang kembali 👋
                        </div>
                    @endif
                @endauth

                <p class="uppercase tracking-[0.3em] text-xs font-semibold text-emerald-600 mb-4">
                    Bouquet Gift & Custom Flower
                </p>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight text-gray-900">
                    Buket cantik untuk
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600">
                        momen spesialmu
                    </span>
                </h1>

                <p class="mt-6 text-gray-600 text-lg leading-relaxed max-w-lg">
                    Moysbouquet menyediakan buket bunga dan custom bouquet uang
                    dengan tampilan elegan untuk wisuda, ulang tahun, anniversary, dan hadiah spesial.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('produk.index') }}"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-gray-900 to-gray-800 hover:from-gray-800 hover:to-gray-700 text-white px-6 py-3 rounded-full transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Lihat Produk
                    </a>

                    @auth
                        <a href="{{ route('customer.pesanan.create') }}"
                            class="inline-flex items-center gap-2 border-2 border-gray-300 hover:border-emerald-600 px-6 py-3 rounded-full hover:bg-emerald-50 transition-all duration-300 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Custom Buket
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 border-2 border-gray-300 hover:border-emerald-600 px-6 py-3 rounded-full hover:bg-emerald-50 transition-all duration-300 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Custom Buket
                        </a>
                    @endauth
                </div>

                {{-- Trust Badges --}}
                <div class="flex flex-wrap gap-6 mt-8 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-600">500+ Pesanan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-600">100% Pelanggan Puas</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-sm text-gray-600">Pengiriman Cepat</span>
                    </div>
                </div>
            </div>

            <div class="relative animate-fadeInUp delay-200">
                <div class="absolute -top-6 -left-6 w-60 h-60 bg-rose-500 rounded-full blur-3xl opacity-40"></div>
                <div class="absolute -bottom-6 -right-6 w-60 h-60 bg-pink-500 rounded-full blur-3xl opacity-40"></div>

                <div
                    class="relative bg-white rounded-3xl shadow-2xl p-5 border border-stone-100 transform hover:scale-105 transition-transform duration-500">

                    <div
                        class="h-[420px] rounded-2xl bg-gradient-to-br from-rose-200 via-white to-pink-200 flex items-center justify-center overflow-hidden relative">

                        {{-- Logo Image --}}
                        <div class="flex flex-col items-center justify-center">
                            <img src="{{ asset('images/logooo.png') }}" alt="Moysbouquet Logo"
                                class="w-72 h-72 object-contain rounded-full shadow-lg animate-float">

                            <p class="text-pink-500 text-sm mt-4 tracking-wide">
                                #BuketUntukSemua
                            </p>
                        </div>

                        {{-- Decorative Elements --}}
                        <div class="absolute top-4 left-4 text-2xl opacity-20">🌸</div>
                        <div class="absolute bottom-4 right-4 text-2xl opacity-20">💖</div>
                        <div class="absolute top-1/2 left-0 text-xl opacity-10">🌿</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- LAYANAN KAMI --}}
        <section class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="text-center mb-12">
                    <p class="uppercase tracking-[0.3em] text-xs font-semibold text-emerald-600 mb-2">
                        Our Services
                    </p>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Layanan Kami</h2>
                    <p class="text-gray-500 mt-2 max-w-md mx-auto">Pilih buket sesuai kebutuhan momenmu.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    {{-- Card 1: Buket Bunga --}}
                    <div
                        class="service-card p-6 rounded-2xl bg-gradient-to-br from-pink-50 to-white border border-pink-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-16 h-16 bg-pink-100 rounded-2xl flex items-center justify-center mb-5">
                            <div class="text-4xl">🌸</div>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900">Buket Bunga</h3>
                        <p class="text-gray-600 mt-2 leading-relaxed">
                            Buket bunga cantik dengan berbagai tema warna dan ukuran untuk berbagai acara.
                        </p>
                        <a href="{{ route('produk.index') }}"
                            class="inline-flex items-center gap-1 mt-4 text-pink-600 font-medium text-sm hover:gap-2 transition-all group">
                            Lihat Koleksi
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                    {{-- Card 2: Buket Custom Uang --}}
                    <div
                        class="service-card p-6 rounded-2xl bg-gradient-to-br from-purple-50 to-white border border-purple-100 shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-5">
                            <div class="text-4xl">🎁</div>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900">Buket Custom Uang</h3>
                        <p class="text-gray-600 mt-2 leading-relaxed">
                            Pilih sendiri warna, ukuran, bentuk, dan aksesoris buket sesuai keinginan.
                        </p>
                        <a href="{{ route('custom.create') }}"
                            class="inline-flex items-center gap-1 mt-4 text-purple-600 font-medium text-sm hover:gap-2 transition-all group">
                            Buat Custom
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- TESTIMONIALS SECTION (Optional) --}}
        <section class="bg-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="text-center mb-10">
                    <p class="uppercase tracking-[0.3em] text-xs font-semibold text-emerald-600 mb-2">
                        Testimonials
                    </p>
                    <h2 class="text-3xl font-bold text-gray-900">Apa Kata Mereka?</h2>
                    <p class="text-gray-500 mt-2">Pelanggan yang sudah bahagia dengan buket dari Moysbouquet</p>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center">
                                <span class="text-emerald-600 font-bold">RA</span>
                            </div>
                            <div>
                                <p class="font-semibold">Rina A.</p>
                                <div class="flex text-amber-400 text-sm">★★★★★</div>
                            </div>
                        </div>
                        <p class="text-gray-600">"Buketnya cantik banget! Sesuai dengan request dan pengiriman cepat.
                            Makasih Moysbouquet!"</p>
                    </div>

                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <span class="text-purple-600 font-bold">BD</span>
                            </div>
                            <div>
                                <p class="font-semibold">Budi D.</p>
                                <div class="flex text-amber-400 text-sm">★★★★★</div>
                            </div>
                        </div>
                        <p class="text-gray-600">"Custom buket uangnya bagus banget, harganya juga terjangkau.
                            Recomended!"</p>
                    </div>

                    <div class="bg-stone-50 rounded-2xl p-6 border border-stone-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center">
                                <span class="text-pink-600 font-bold">SN</span>
                            </div>
                            <div>
                                <p class="font-semibold">Siti N.</p>
                                <div class="flex text-amber-400 text-sm">★★★★★</div>
                            </div>
                        </div>
                        <p class="text-gray-600">"Pelayanannya ramah, buketnya fresh dan wangi. Pasti order lagi!"</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 text-white mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid md:grid-cols-4 gap-8">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-3 mb-4">
                    {{-- Logo --}}
                    <img 
                        src="{{ asset('images/logooo.png') }}" 
                        alt="Moysbouquet Logo"
                        class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-md"
                    >

                    <div>
                        <h3 class="font-bold text-lg tracking-wide text-rose-300">
                            Moysbouquet
                        </h3>
                        <p class="text-xs text-gray-400">
                            Flower & Gift
                        </p>
                    </div>
                </div>

                <p class="text-gray-400 text-sm leading-relaxed">
                    Buket cantik dan hadiah spesial untuk setiap momen berharga kamu 💐
                </p>
            </div>

            {{-- Menu --}}
            <div>
                <h4 class="font-semibold mb-4 text-white">Menu</h4>

                <ul class="space-y-3 text-gray-400 text-sm">
                    <li>
                        <a href="{{ route('produk.index') }}"
                            class="hover:text-rose-300 transition duration-300">
                            Produk
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('customer.pesanan.create') }}"
                            class="hover:text-rose-300 transition duration-300">
                            Custom Buket
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('cek-pesanan.index') }}"
                            class="hover:text-rose-300 transition duration-300">
                            Cek Pesanan
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Social Media --}}
            <div>
                <h4 class="font-semibold mb-4 text-white">Sosial Media</h4>

                <ul class="space-y-3 text-gray-400 text-sm">
                    <li>
                        <a href="https://www.instagram.com/moys.bouquet?igsh=MTB2NjNma2c5MTR0Mw%3D%3D&utm_source=qr"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center gap-3 hover:text-white transition-all duration-300 group">

                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"
                                    fill="url(#instagram-gradient)" />

                                <defs>
                                    <linearGradient id="instagram-gradient"
                                        x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#F58529" />
                                        <stop offset="30%" stop-color="#DD2A7B" />
                                        <stop offset="60%" stop-color="#8134AF" />
                                        <stop offset="90%" stop-color="#515BD4" />
                                    </linearGradient>
                                </defs>
                            </svg>

                            <span class="group-hover:text-rose-300 transition-colors">
                                @moys.bouquet
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="font-semibold mb-4 text-white">Kontak</h4>

                <ul class="space-y-4 text-gray-400 text-sm">

                    {{-- Phone --}}
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 text-rose-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                            </path>
                        </svg>

                        <span>+62 813-1867-9110</span>
                    </li>

                    {{-- Address --}}
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 text-rose-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z">
                            </path>

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>

                        <span>
                            Jamupu, Mandalawangi, Salopa, Kabupaten Tasikmalaya, <br>
                            Jawa Barat, Indonesia
                        </span>
                    </li>

                </ul>
            </div>
        </div>

        {{-- Bottom --}}
        <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500 text-sm">
            © {{ date('Y') }} 
            <span class="text-rose-300 font-medium">Moysbouquet</span>. 
            All rights reserved.
        </div>
    </div>
</footer>

</body>

</html>
