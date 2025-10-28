<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Affiche la liste des articles
     *
     * @return View
     */
    public function index(): View
    {
        $query = Article::with(['user', 'categories']);
        
        // Filtrer par catégorie si spécifié
        if (request()->has('category')) {
            $query->whereHas('categories', function($q) {
                $q->where('slug', request('category'));
            });
        }
        
        $articles = $query->orderBy('date_publication', 'desc')->get();
        $categories = Category::all();
        
        return view('articles.list', compact('articles', 'categories'));
    }

    /**
     * Affiche le formulaire de création d'un article
     *
     * @return View
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('articles.create', compact('categories'));
    }

    /**
     * Enregistre un nouvel article
     *
     * @param StoreArticleRequest $request
     * @return RedirectResponse
     */
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $validated['image'] = 'https://picsum.photos/800/400';
        $validated['user_id'] = auth()->id();

        $article = Article::create($validated);
        
        // Attacher les catégories
        if ($request->has('categories')) {
            $article->categories()->attach($request->categories);
        }

        return redirect()->route('articles.index')
                         ->with('success', 'Article créé avec succès.');
    }

    /**
     * Affiche un article spécifique
     *
     * @param  string  $slug
     * @return View
     */
    public function show($slug): View
    {
        $article = Article::with(['user', 'categories'])->where('slug', $slug)->firstOrFail();
        return view('articles.show', compact('article'));
    }

    /**
     * Affiche le formulaire d'édition d'un article
     *
     * @param string $slug
     * @return View
     */
    public function edit(string $slug): View
    {
        $article = Article::with('categories')->where('slug', $slug)->firstOrFail();
        
        // Vérifier que l'utilisateur est l'auteur de l'article
        if ($article->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas l\'autorisation de modifier cet article.');
        }
        
        $categories = Category::all();
        return view('articles.edit', compact('article', 'categories'));
    }

    /**
     * Met à jour un article existant
     *
     * @param UpdateArticleRequest $request
     * @param string $slug
     * @return RedirectResponse
     */
    public function update(UpdateArticleRequest $request, $slug): RedirectResponse
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        
        // Vérifier que l'utilisateur est l'auteur de l'article
        if ($article->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas l\'autorisation de modifier cet article.');
        }

        // La validation est déjà effectuée par UpdateArticleRequest
        $validated = $request->validated();

        $article->update($validated);
        
        // Synchroniser les catégories
        if ($request->has('categories')) {
            $article->categories()->sync($request->categories);
        } else {
            $article->categories()->detach();
        }

        return redirect()->route('articles.show', $article->slug)
                         ->with('success', 'Article mis à jour avec succès.');
    }

    /**
     * Supprime un article
     *
     * @param string $slug
     * @return RedirectResponse
     */
    public function destroy(string $slug): RedirectResponse
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        
        // Vérifier que l'utilisateur est l'auteur de l'article
        if ($article->user_id !== auth()->id()) {
            abort(403, 'Vous n\'avez pas l\'autorisation de supprimer cet article.');
        }
        
        $article->delete();

        return redirect()->route('articles.index')
                         ->with('success', 'Article supprimé avec succès.');
    }
}
