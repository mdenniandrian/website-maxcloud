    <section id="testimonials" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900">Apa Kata Mereka?</h2>
                <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Kami bangga telah membantu ribuan bisnis bertumbuh dan sukses secara online.</p>
            </div>

            @if($testimonials->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($testimonials as $testimonial)
                <div class="bg-slate-50 p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow">
                    <div class="flex items-center mb-6">
                        @if($testimonial->avatar_path)
                            <img class="h-14 w-14 rounded-full object-cover" src="{{ Storage::url($testimonial->avatar_path) }}" alt="{{ $testimonial->name }}">
                        @else
                            <span class="h-14 w-14 rounded-full bg-indigo-200 text-indigo-700 flex items-center justify-center text-xl font-bold">
                                {{ substr($testimonial->name, 0, 1) }}
                            </span>
                        @endif
                        <div class="ml-4">
                            <p class="font-bold text-slate-900">{{ $testimonial->name }}</p>
                            <p class="text-sm text-slate-600">{{ $testimonial->role }}</p>
                        </div>
                    </div>
                    <div class="text-slate-700 prose">
                        {!! $testimonial->content !!}
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>
    
