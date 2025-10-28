@extends('layouts.app')

@section('content')
    <article class="max-w-4xl mx-auto pt-24 pb-6">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Retour aux articles
            </a>
            
            @auth
                @if($article->user_id === auth()->id())
                    <div class="space-x-2">
                        <a href="{{ route('articles.edit', $article->slug) }}" 
                           class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                            Modifier
                        </a>
                        <form action="{{ route('articles.destroy', $article->slug) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                Supprimer
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <header class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $article->titre }}</h1>
            <div class="text-gray-500 text-sm mb-3">
                Publié le {{ $article->date_publication->format('d/m/Y à H:i') }} par {{ $article->user->name }}
            </div>
            
            <!-- Catégories -->
            <div class="flex flex-wrap gap-2">
                @foreach($article->categories as $category)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white" 
                          style="background-color: {{ $category->color }}">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>
        </header>

        @if($article->image)
            <div class="mb-8">
                <img src="{{ $article->image }}" alt="{{ $article->titre }}" class="w-full h-auto rounded-lg shadow-md">
            </div>
        @endif

        <div class="prose max-w-none">
            <p class="text-lg text-gray-700 mb-6">{{ $article->description }}</p>

            @if($article->contenu)
                @foreach($article->contenu_array as $paragraphe)
                    <p class="mb-4 text-gray-700">{{ $paragraphe }}</p>
                @endforeach
            @else
                <p class="text-gray-600 italic">Contenu de l'article à venir...</p>
            @endif
        </div>
    </article>
@endsection
