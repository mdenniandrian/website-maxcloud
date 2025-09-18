<section id="blog" class="py-10 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900">Dari Blog Kami</h2>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Baca wawasan, tutorial, dan berita terbaru dari para ahli di MaxCloud.</p>
        </div>

        @if($posts->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden flex flex-col transition-transform duration-300 hover:-translate-y-2">
                    <a href="{{ route('blog.show', $post->slug) }}">
                        <img class="h-56 w-full object-cover" src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}">
                    </a>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-bold text-slate-900">{{ $post->title }}</h3>
                        <p class="mt-2 text-slate-600 flex-grow">{!! \Illuminate\Support\Str::limit(strip_tags($post->content), 120) !!}</p>
                        <div class="mt-4 pt-4 border-t border-slate-200">
                            <a href="{{ route('blog.show', $post->slug) }}" class="font-semibold text-indigo-600 hover:text-indigo-700">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @else
        <div class="text-center text-slate-500 py-10">
            <p>Belum ada artikel yang dipublikasikan.</p>
        </div>
        @endif
    </div>
</section>

