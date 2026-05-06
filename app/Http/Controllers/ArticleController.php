<?php

namespace App\Http\Controllers;

class ArticleController extends Controller
{
    public array $articles = [
        [
            'id' => 1,
            'title' => 'Laravel e Controller: perche usarli',
            'author' => 'Alessandro Favero',
            'category' => 'Laravel',
            'description' => 'I controller permettono di separare la logica di business dalle rotte. In questo modo il file web.php resta pulito e leggibile, mentre le operazioni applicative vivono in classi dedicate.',
        ],
        [
            'id' => 2,
            'title' => 'Named Routes in pratica',
            'author' => 'Redazione Blog',
            'category' => 'Routing',
            'description' => 'Le named routes semplificano il collegamento tra pagine Blade e rotte. Se cambi URI in futuro, ti basta aggiornare la rotta senza toccare tutti i link nelle viste.',
        ],
        [
            'id' => 3,
            'title' => 'Blade: passare dati alle viste',
            'author' => 'Team Formazione',
            'category' => 'Blade',
            'description' => 'Con Blade puoi ciclare array, mostrare dettagli e creare pagine dinamiche. Separare i dati nel controller rende il codice piu ordinato e facile da manutenere.',
        ],
    ];

    public function home()
    {
        return view('home', [
            'articlesCount' => count($this->articles),
            'latestArticle' => $this->articles[0],
        ]);
    }

    public function index()
    {
        return view('posts.index', [
            'articles' => $this->articles,
        ]);
    }

    public function show(int $id)
    {
        foreach ($this->articles as $article) {
            if ($article['id'] === $id) {
                return view('posts.show', [
                    'article' => $article,
                ]);
            }
        }

        abort(404);
    }
}
