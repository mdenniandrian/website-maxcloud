<div class="container mx-auto px-6 py-16">
    <article class="max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-xl shadow-lg">
        <h1 class="text-4xl lg:text-5xl font-extrabold text-slate-900">{{ $post->title }}</h1>
        <p class="text-slate-500 mt-4 text-lg">Dipublikasikan pada {{ $post->published_at->format('d F Y') }}</p>
        
        @if($post->thumbnail)
            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="rounded-lg my-8 w-full h-auto max-h-[500px] object-cover">
        @endif

        <div class="prose prose-lg max-w-none prose-indigo mt-8">
            {!! $post->content !!}
        </div>
    </article>
</div>
