<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 justify-center">
    @forelse ($packages as $package)
        <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col">
            <!-- Nama Paket -->
            <h3 class="text-2xl font-bold text-slate-900">{{ $package->name }}</h3>
            <p class="mt-1 text-slate-500">{{ $package->description }}</p>

            <!-- Harga -->
            <div class="mt-6">
                <span class="text-5xl font-extrabold text-slate-900">Rp{{ number_format($package->price, 0, ',', '.') }}</span>
                <span class="text-slate-500 font-medium">/bulan</span>
            </div>

            <!-- Daftar Fitur -->
            <ul class="mt-8 space-y-4 text-slate-600 flex-grow">
                <li class="flex items-center">
                    <svg class="w-5 h-5 text-indigo-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M12 6V3m0 18v-3m6-9h-2m-4 0H9m-2 12H5m14 0h-2m-4 0H9"></path></svg>
                    CPU &nbsp;<span class="font-semibold">{{ $package->cpu_cores }} Core</span>
                </li>
                <li class="flex items-center">
                    <svg class="w-5 h-5 text-indigo-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    RAM &nbsp;<span class="font-semibold">{{ $package->memory }} GB</span>
                </li>
                <li class="flex items-center">
                    <svg class="w-5 h-5 text-indigo-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"></path></svg>
                    NVMe SSD &nbsp;<span class="font-semibold">{{ $package->storage }} GB</span>
                </li>
                <li class="flex items-center">
                    <svg class="w-5 h-5 text-indigo-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 0h-4m4 0l-5-5"></path></svg>
                    Bandwidth Internet up to&nbsp;<span class="font-semibold">{{ $package->bandwidth }} Gbps</span>
                </li>
            </ul>

            <!-- Tombol Order -->
            <a href="#" class="mt-8 block w-full text-center bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition-colors">
                Order Sekarang
            </a>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <p class="text-slate-500 text-lg">Saat ini belum ada paket yang tersedia. Silakan tambahkan melalui panel admin.</p>
        </div>
    @endforelse
</div>

