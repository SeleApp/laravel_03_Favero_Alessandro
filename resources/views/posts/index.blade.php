<x-layout>
    <h1 class="mb-4">Tutti gli articoli</h1>

    <div class="row g-4">
        @foreach ($articles as $article)
            <x-card :article="$article" />
        @endforeach
    </div>
</x-layout>
