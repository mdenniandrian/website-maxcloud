<div class="container mx-auto px-6 py-16">
    <h1 class="text-4xl lg:text-5xl font-extrabold text-slate-900 text-center">Blog & Artikel Terbaru</h1>
    <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600 text-center">
        Dapatkan wawasan, tutorial, dan berita terbaru dari dunia cloud hosting.
    </p>

    <div class="mt-16 grid gap-12 max-w-4xl mx-auto">
        @forelse($posts as $post)
            <article class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300">
                <a href="{{ route('blog.show', $post) }}">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="rounded-lg mb-6 w-full h-64 object-cover">
                    @endif
                    <h2 class="text-3xl font-bold text-slate-900 hover:text-indigo-600 transition-colors">{{ $post->title }}</h2>
                </a>
                <p class="text-slate-500 mt-2">{{ $post->published_at->format('d F Y') }}</p>
                <div class="mt-4 text-slate-600 text-lg leading-relaxed">
                    {!! Str::limit(strip_tags($post->content), 250) !!}
                </div>
                <a href="{{ route('blog.show', $post) }}" class="mt-6 inline-block text-indigo-600 font-semibold hover:underline">
                    Baca Selengkapnya &rarr;
                </a>
            </article>
        @empty
            <div class="text-center py-12">
                <p class="text-slate-500 text-lg">Belum ada artikel yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-16">
        {{ $posts->links() }}
    </div>
</div>
