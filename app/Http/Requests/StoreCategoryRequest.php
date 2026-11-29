<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà contrôlé par permission:category.manage
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Une catégorie porte déjà ce nom.',
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nom', 'description' => 'description'];
    }
}
