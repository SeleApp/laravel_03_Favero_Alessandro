<x-layout>
    <article class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <p class="mb-2">
                <span class="badge text-bg-dark">{{ $article['category'] }}</span>
            </p>

            <h1 class="mb-3">{{ $article['title'] }}</h1>
            <p class="text-secondary mb-4">Scritto da {{ $article['author'] }}</p>

            <p class="mb-4">{{ $article['description'] }}</p>

            <a href="{{ route('article.index') }}" class="btn btn-outline-secondary">Torna all'indice</a>
        </div>
    </article>
</x-layout>
