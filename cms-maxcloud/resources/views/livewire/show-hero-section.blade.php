    <div>
        @if ($hero)
            <section class="relative bg-white pt-10 pb-10 lg:pt-32 lg:pb-10 overflow-hidden">
                <div class="container mx-auto px-6 relative z-10">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                        <!-- Teks di Kiri -->
                        <div class="text-center lg:text-left">
                            @if($hero->tag)
                                <span class="inline-block bg-indigo-100 text-indigo-700 font-semibold px-4 py-2 rounded-full text-sm">{{ $hero->tag }}</span>
                            @endif
                            <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 leading-tight mt-4">
                                {!! nl2br(e($hero->title)) !!}
                            </h1>
                            <p class="mt-6 text-lg lg:text-xl text-slate-600">
                                {{ $hero->subtitle }}
                            </p>
                            <div class="mt-10 flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                                @if($hero->button_text_1 && $hero->button_link_1)
                                    <a href="{{ $hero->button_link_1 }}" class="w-full sm:w-auto px-8 py-4 bg-indigo-600 text-white font-semibold rounded-lg shadow-lg hover:bg-indigo-700 transition-all text-center">{{ $hero->button_text_1 }}</a>
                                @endif
                                @if($hero->button_text_2 && $hero->button_link_2)
                                    <a href="{{ $hero->button_link_2 }}" class="w-full sm:w-auto px-8 py-4 bg-slate-200 text-slate-800 font-semibold rounded-lg hover:bg-slate-300 transition-colors text-center">{{ $hero->button_text_2 }}</a>
                                @endif
                            </div>
                        </div>
                        <!-- Gambar di Kanan -->
                        <div class="hidden lg:block">
                             <img src="{{ Storage::url($hero->image_path) }}" alt="{{ $hero->title }}" class="rounded-xl shadow-2xl">
                        </div>
                    </div>
                </div>
            </section>
        @else
            <!-- Tampilkan sesuatu jika tidak ada hero section yang aktif -->
            <div class="text-center py-20 bg-white">
                <p>Hero section belum diatur.</p>
            </div>
        @endif
    </div>
    
