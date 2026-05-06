<div class="col-12 col-md-6 col-lg-4">
    <div class="card h-100 border-0 shadow-sm">
        <div class="card-body d-flex flex-column">
            <span class="badge text-bg-secondary align-self-start mb-2">{{ $article['category'] }}</span>
            <h2 class="h5">{{ $article['title'] }}</h2>
            <p class="text-secondary mb-3">Autore: {{ $article['author'] }}</p>

            <p class="mb-4">{{ \Illuminate\Support\Str::limit($article['description'], 90) }}</p>

            <a class="btn btn-outline-primary mt-auto" href="{{ route('article.show', ['id' => $article['id']]) }}">Apri dettaglio</a>
        </div>
    </div>
</div>
