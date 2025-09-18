<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'MaxCloud Hosting' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    {{-- Tambahkan Alpine.js untuk interaktivitas --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">

    <div x-data="{ open: false }">
        <!-- Header / Navigasi -->
        <header id="header" class="bg-blue/200 backdrop-blur-lg sticky top-0 z-50 shadow-sm">
            <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" class="text-2xl font-bold text-slate-900">
                    <img src="{{ asset('images/maxcloud.png') }}" alt="MaxCloud Logo" class="h-8 w-auto inline-block align-middle">
                </a>
                
                {{-- Menu Desktop --}}
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="/#features" class="text-slate-600 hover:text-indigo-600 transition-colors">Fitur</a>
                    <a href="#" class="text-slate-600 hover:text-indigo-600 transition-colors">Harga</a>
                    <a href="{{ route('blog.index') }}" class="text-slate-600 hover:text-indigo-600 transition-colors">Blog</a>
                    <a href="#" class="text-slate-600 hover:text-indigo-600 transition-colors">Tentang Kami</a>
                </div>
                <div class="hidden lg:flex items-center space-x-4">
                    <a href="/admin" class="px-5 py-2 text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition-colors">Login</a>
                    <a href="#" class="px-5 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 transition-colors">Daftar</a>
                </div>

                {{-- Tombol Hamburger Menu Mobile --}}
                <div class="lg:hidden">
                    <button @click="open = !open" class="text-slate-600 hover:text-indigo-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </nav>

            {{-- Panel Menu Mobile --}}
            <div x-show="open" @click.away="open = false" class="lg:hidden bg-white shadow-lg">
                <div class="px-4 pt-2 pb-4 space-y-2">
                    <a href="/#features" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-100">Fitur</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-100">Harga</a>
                    <a href="{{ route('blog.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-100">Blog</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-100">Tentang Kami</a>
                    <hr class="my-2 border-slate-200">
                    <a href="/admin" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-indigo-600 hover:bg-slate-100">Login</a>
                    <a href="#" class="block w-full text-center px-3 py-2 rounded-md text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700">Daftar</a>
                </div>
            </div>
        </header>

        <!-- Konten Halaman akan dimasukkan di sini -->
        <main>
            {{ $slot }}
        </main>
    </div>

</body>
</html>

