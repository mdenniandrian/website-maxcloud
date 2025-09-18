<section id="features" class="py-25 w-full bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900">Solusi Cloud Hosting Terbaik</h2>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Kami menyediakan infrastruktur berperforma tinggi yang dirancang untuk kecepatan, keamanan, dan skalabilitas.</p>
        </div>

        @if($features->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-center">
            @foreach($features as $feature)
                <div class="bg-slate-50 p-8 rounded-xl border border-slate-200 flex flex-col items-center text-center">
                    <div class="bg-indigo-100 text-indigo-600 rounded-lg w-12 h-12 flex items-center justify-center">
                        {!! $feature->svg_icon !!}
                    </div>
                    <h3 class="mt-6 text-xl font-bold text-slate-900">{{ $feature->title }}</h3>
                    <p class="mt-2 text-slate-600">{{ $feature->description }}</p>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</section>


