    <section class="py-20 bg-indigo-700">
        <div class="container mx-auto px-6 text-center">
            @if($cta)
                <h2 class="text-4xl lg:text-5xl font-extrabold text-white">{{ $cta->title }}</h2>
                <p class="mt-4 max-w-3xl mx-auto text-lg text-indigo-200">{{ $cta->subtitle }}</p>
                <a href="{{ $cta->button_url }}" class="mt-8 inline-block bg-white text-indigo-600 font-semibold px-8 py-4 rounded-lg shadow-lg hover:bg-slate-100 transition-colors">
                    {{ $cta->button_text }}
                </a>
            @else
                <!-- Tampilan default jika tidak ada CTA yang aktif di database -->
                <h2 class="text-4xl lg:text-5xl font-extrabold text-white">Siap Meningkatkan Bisnis Anda?</h2>
                <p class="mt-4 max-w-3xl mx-auto text-lg text-indigo-200">Bergabunglah dengan ribuan pelanggan puas yang telah mempercayakan infrastruktur mereka kepada kami.</p>
                <a href="#" class="mt-8 inline-block bg-white text-indigo-600 font-semibold px-8 py-4 rounded-lg shadow-lg hover:bg-slate-100 transition-colors">
                    Mulai Sekarang
                </a>
            @endif
        </div>
    </section>
    
