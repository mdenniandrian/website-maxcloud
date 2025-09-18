    <section id="faq" class="py-20 bg-slate-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900">Pertanyaan Umum</h2>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Tidak menemukan jawaban yang Anda cari? Hubungi tim support kami.</p>
            </div>

            @if($faqs->isNotEmpty())
                <div class="max-w-4xl mx-auto space-y-4">
                    @foreach($faqs as $faq)
                        <div x-data="{ open: false }" class="bg-white rounded-xl shadow-sm border border-slate-200">
                            <button @click="open = !open" class="w-full flex justify-between items-center text-left p-6">
                                <h3 class="font-bold text-lg text-slate-900">{{ $faq->question }}</h3>
                                <span :class="{'rotate-180': open, 'rotate-0': !open}" class="transform transition-transform duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-indigo-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                            </button>
                            <div x-show="open" x-collapse class="px-6 pb-6 pt-2">
                                <div class="prose max-w-none text-slate-600">
                                    {!! $faq->answer !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    
