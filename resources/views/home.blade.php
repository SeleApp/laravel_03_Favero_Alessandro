<x-layout>
    <div class="p-5 mb-4 bg-white border rounded-4 shadow-sm">
        <h1 class="display-5 fw-bold mb-3">Benvenuto nel Blog</h1>
        <p class="lead mb-4">
            Questo progetto usa i controller per separare la business logic dalle rotte.
            Al momento sono disponibili {{ $articlesCount }} articoli.
        </p>

        <a href="{{ route('article.index') }}" class="btn btn-primary">Vai all'indice articoli</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-3">Ultimo articolo in evidenza</h2>
            <h3 class="h5">{{ $latestArticle['title'] }}</h3>
            <p class="text-secondary mb-2">Categoria: {{ $latestArticle['category'] }} - Autore: {{ $latestArticle['author'] }}</p>
            <a href="{{ route('article.show', ['id' => $latestArticle['id']]) }}" class="btn btn-outline-dark btn-sm">Leggi dettaglio</a>
        </div>
    </div>
</x-layout>
