<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:10',
            'contenu' => 'required|string',
            'date_publication' => 'required|date',
            'categories' => 'required|array|min:1|max:3',
            'categories.*' => 'exists:categories,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'titre.required' => 'Le titre est obligatoire',
            'titre.min' => 'Le titre doit contenir au moins 3 caractères',
            'description.required' => 'La description est obligatoire',
            'description.min' => 'La description doit contenir au moins 10 caractères',
            'contenu.required' => 'Le contenu est obligatoire',
            'date_publication.required' => 'La date de publication est obligatoire',
            'date_publication.date' => 'La date de publication n\'est pas valide',
            'categories.required' => 'Vous devez sélectionner au moins une catégorie',
            'categories.min' => 'Vous devez sélectionner au moins une catégorie',
            'categories.max' => 'Vous ne pouvez sélectionner que 3 catégories maximum',
            'categories.*.exists' => 'Une des catégories sélectionnées n\'existe pas',
        ];
    }
}
