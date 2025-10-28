@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto pt-24 pb-6">
        @if($errors->any())
            <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded">
                <p class="font-bold">Erreur de validation</p>
                <ul class="list-disc pl-5 mt-2 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <form action="{{ route('articles.update', $article->slug) }}" method="POST" class="space-y-8 p-6 sm:p-8">
                @method('PUT')
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <label for="titre" class="block text-sm font-medium text-gray-700">Titre <span class="text-red-500">*</span></label>
                        <input type="text" name="titre" id="titre" value="{{ old('titre', $article->titre) }}" required
                               class="mt-2 px-3 py-2 block w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('titre') border-red-500 @enderror">
                        @error('titre')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-6">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description <span class="text-red-500">*</span></label>
                        <textarea name="description" id="description" rows="3" required
                                 class="mt-2 px-3 py-2 block w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('description') border-red-500 @enderror">{{ old('description', $article->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-6">
                        <label for="contenu" class="block text-sm font-medium text-gray-700">Contenu <span class="text-red-500">*</span></label>
                        <textarea name="contenu" id="contenu" rows="10" required
                                 class="mt-2 px-3 py-2 block w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('contenu') border-red-500 @enderror">{{ old('contenu', $article->contenu) }}</textarea>
                        <p class="mt-2 text-sm text-gray-500">Séparez les paragraphes par une ligne vide.</p>
                        @error('contenu')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_publication" class="block text-sm font-medium text-gray-700">Date de publication <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="date_publication" id="date_publication"
                               value="{{ old('date_publication', \Carbon\Carbon::parse($article->date_publication)->format('Y-m-d\TH:i')) }}" required
                               class="mt-2 px-3 py-2 block w-full rounded-md border border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 @error('date_publication') border-red-500 @enderror">
                        @error('date_publication')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégories <span class="text-red-500">*</span> <span class="text-xs text-gray-500">(1 à 3 max)</span></label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($categories as $category)
                                <label class="flex items-center space-x-2 p-3 border border-gray-300 rounded-md hover:bg-gray-50 cursor-pointer transition-colors @error('categories') border-red-500 @enderror">
                                    <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                           {{ in_array($category->id, old('categories', $article->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm font-medium text-gray-700">{{ $category->name }}</span>
                                    <span class="inline-block w-3 h-3 rounded-full ml-auto" style="background-color: {{ $category->color }}"></span>
                                </label>
                            @endforeach
                        </div>
                        @error('categories')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('articles.show', $article->slug) }}"
                       class="px-5 py-2.5 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center py-2.5 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
@endsection
