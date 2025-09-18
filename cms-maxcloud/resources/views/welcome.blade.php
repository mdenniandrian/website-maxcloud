<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MaxCloud - Layanan Cloud Hosting Cepat & Andal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">

    <!-- Header / Navigasi -->
    <header id="header" class="bg-white/80 backdrop-blur-lg sticky top-0 z-50 shadow-sm">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="text-2xl font-bold text-slate-900">
                Max<span class="text-indigo-600">Cloud</span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="#" class="text-slate-600 hover:text-indigo-600 transition-colors">Fitur</a>
                <a href="#" class="text-slate-600 hover:text-indigo-600 transition-colors">Harga</a>
                <a href="/blog" class="text-slate-600 hover:text-indigo-600 transition-colors">Blog</a>
                <a href="#" class="text-slate-600 hover:text-indigo-600 transition-colors">Tentang Kami</a>
            </div>

            <!-- Tombol Aksi Desktop -->
            <div class="hidden lg:flex items-center space-x-4">
                <a href="https://app.maxcloud.id/login" class="px-5 py-2 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition-colors">Login</a>
                <a href="https://app.maxcloud.id/register" class="px-5 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition-colors">Daftar</a>
            </div>

            <!-- Tombol Menu Mobile -->
            <button id="mobile-menu-button" class="lg:hidden text-slate-800 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </nav>

        <!-- Menu Mobile (Hidden by default) -->
        <div id="mobile-menu" class="hidden lg:hidden px-6 pt-2 pb-4 space-y-2">
            <a href="#" class="block text-slate-600 hover:text-indigo-600 transition-colors py-2">Fitur</a>
            <a href="#" class="block text-slate-600 hover:text-indigo-600 transition-colors py-2">Harga</a>
            <a href="/blog" class="block text-slate-600 hover:text-indigo-600 transition-colors py-2">Blog</a>
            <a href="#" class="block text-slate-600 hover:text-indigo-600 transition-colors py-2">Tentang Kami</a>
            <div class="border-t border-slate-200 mt-4 pt-4 flex flex-col space-y-3">
                 <a href="/admin" class="w-full text-center px-5 py-2 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition-colors">Login</a>
                <a href="#" class="w-full text-center px-5 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition-colors">Daftar</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="bg-white py-20 lg:py-32">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 leading-tight">
                    Cloud VPS <span class="text-indigo-600">Super Cepat</span> untuk Semua Kebutuhan Anda
                </h1>
                <p class="mt-6 max-w-2xl mx-auto text-lg text-slate-600">
                    Didukung teknologi NVMe SSD terbaru, jaringan super cepat, dan jaminan uptime 99.9% untuk memastikan aplikasi Anda selalu online.
                </p>
                <a href="#pricing" class="mt-10 inline-block bg-indigo-600 text-white font-bold text-lg px-8 py-4 rounded-lg shadow-lg hover:bg-indigo-700 transition-transform hover:scale-105">
                    Lihat Semua Paket
                </a>
            </div>
        </section>

        <!-- Social Proof -->
        <section class="py-12 bg-slate-100">
            <div class="container mx-auto px-6">
                <p class="text-center text-sm font-semibold text-slate-500 uppercase tracking-wider">
                    Dipercaya oleh Ratusan Startup dan Developer
                </p>
                <div class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 items-center">
                    <!-- Ganti dengan logo klien Anda -->
                    <img src="https://placehold.co/150x50/cbd5e1/475569?text=ClientLogo" alt="Logo Klien 1" class="mx-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                    <img src="https://placehold.co/150x50/cbd5e1/475569?text=ClientLogo" alt="Logo Klien 2" class="mx-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                    <img src="https://placehold.co/150x50/cbd5e1/475569?text=ClientLogo" alt="Logo Klien 3" class="mx-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                    <img src="https://placehold.co/150x50/cbd5e1/475569?text=ClientLogo" alt="Logo Klien 4" class="mx-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                    <img src="https://placehold.co/150x50/cbd5e1/475569?text=ClientLogo" alt="Logo Klien 5" class="mx-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                    <img src="https://placehold.co/150x50/cbd5e1/475569?text=ClientLogo" alt="Logo Klien 6" class="mx-auto grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition-all">
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 lg:py-24">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold text-slate-900">Kenapa Memilih MaxCloud?</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-slate-600">
                        Kami menyediakan infrastruktur terbaik untuk performa dan keandalan maksimal.
                    </p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12">
                    <!-- Fitur 1 -->
                    <div class="text-center">
                        <div class="bg-indigo-100 text-indigo-600 w-16 h-16 rounded-xl mx-auto flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-slate-900">Performa Tinggi</h3>
                        <p class="mt-2 text-slate-600">Semua server kami menggunakan NVMe SSD dan prosesor Intel Xeon terbaru untuk kecepatan tanpa kompromi.</p>
                    </div>
                    <!-- Fitur 2 -->
                    <div class="text-center">
                        <div class="bg-indigo-100 text-indigo-600 w-16 h-16 rounded-xl mx-auto flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-slate-900">Keamanan Terjamin</h3>
                        <p class="mt-2 text-slate-600">Dilengkapi dengan DDoS Protection dan Firewall gratis untuk melindungi aplikasi Anda dari serangan.</p>
                    </div>
                    <!-- Fitur 3 -->
                    <div class="text-center">
                        <div class="bg-indigo-100 text-indigo-600 w-16 h-16 rounded-xl mx-auto flex items-center justify-center">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-slate-900">Dukungan 24/7</h3>
                        <p class="mt-2 text-slate-600">Tim support ahli kami siap membantu Anda kapan saja melalui live chat, tiket, dan telepon.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section id="pricing" class="py-20 lg:py-24 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold text-slate-900">Paket Cloud VPS Fleksibel</h2>
                    <p class="mt-4 max-w-2xl mx-auto text-slate-600">
                        Pilih paket yang paling sesuai dengan kebutuhan Anda. Upgrade kapan saja tanpa downtime.
                    </p>
                </div>
                <!-- Livewire Component untuk menampilkan paket -->
                <livewire:show-packages />
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white">
        <div class="container mx-auto px-6 py-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Kolom 1: About -->
                <div>
                    <h3 class="text-2xl font-bold">
                        Max<span class="text-indigo-400">Cloud</span>
                    </h3>
                    <p class="mt-4 text-slate-400">
                        Menyediakan layanan cloud hosting terdepan dengan teknologi terkini untuk developer dan bisnis di Indonesia.
                    </p>
                </div>
                <!-- Kolom 2: Layanan -->
                <div>
                    <h4 class="text-lg font-semibold tracking-wider uppercase">Layanan</h4>
                    <ul class="mt-4 space-y-3">
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Cloud VPS</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">cPanel Hosting</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Registrasi Domain</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">SSL Certificates</a></li>
                    </ul>
                </div>
                <!-- Kolom 3: Perusahaan -->
                <div>
                    <h4 class="text-lg font-semibold tracking-wider uppercase">Perusahaan</h4>
                    <ul class="mt-4 space-y-3">
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Kontak</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Blog</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <!-- Kolom 4: Hubungi Kami -->
                <div>
                    <h4 class="text-lg font-semibold tracking-wider uppercase">Hubungi Kami</h4>
                    <ul class="mt-4 space-y-3 text-slate-400">
                        <li>Email: support@maxcloud.id</li>
                        <li>Telepon: (021) 1234-5678</li>
                    </ul>
                </div>
            </div>
            <div class="mt-16 pt-8 border-t border-slate-700 text-center text-slate-500">
                &copy; {{ date('Y') }} MaxCloud. All rights reserved.
            </div>
        </div>
    </footer>


    @livewireScripts

    <script>
        // Script untuk toggle menu mobile
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>

