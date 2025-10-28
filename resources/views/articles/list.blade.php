@extends('layouts.app')

@section('content')
    <div class="pt-24 pb-6">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Nos articles</h1>
            @auth
                <a href="{{ route('articles.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Nouvel article
                </a>
            @endauth
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filtres par catégorie -->
        <div class="mb-6 bg-white rounded-lg shadow p-4">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Filtrer par catégorie</h3>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('articles.index') }}" 
                   class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-colors {{ !request('category') ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Toutes
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('articles.index', ['category' => $category->slug]) }}" 
                       class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium text-white transition-opacity {{ request('category') == $category->slug ? 'opacity-100' : 'opacity-70 hover:opacity-100' }}"
                       style="background-color: {{ $category->color }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($articles as $article)
                <article class="bg-white rounded-lg shadow overflow-hidden hover:shadow-md transition-shadow">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">{{ $article->titre }}</h2>
                        
                        <!-- Catégories -->
                        <div class="flex flex-wrap gap-2 mb-3">
                            @foreach($article->categories as $category)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white" 
                                      style="background-color: {{ $category->color }}">
                                    {{ $category->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    
                    <img src="{{ $article->image }}" alt="{{ $article->titre }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">{{ $article->description }}</p>
                        <div class="flex justify-between items-center">
                            <div class="flex flex-col">
                                <span class="text-sm text-gray-500">{{ $article->date_publication->format('d/m/Y') }}</span>
                                <span class="text-xs text-gray-400">Par {{ $article->user->name }}</span>
                            </div>
                            <div class="space-x-2">
                                <a href="{{ route('articles.show', $article->slug) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Lire →
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500">Aucun article pour le moment.</p>
                    @auth
                        <a href="{{ route('articles.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800">
                            Créer le premier article
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>
    </div>
@endsection
