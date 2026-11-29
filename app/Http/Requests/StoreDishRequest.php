<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreDishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà contrôlé par permission:dish.manage
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'max:1000'],
            'allergens' => ['nullable', 'max:255'],
            'is_spicy' => ['boolean'],
            'image' => ['nullable', File::image()->max(2048)], // 2 Mo maximum
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du plat est obligatoire.',
            'category_id.required' => 'Choisissez une catégorie.',
            'price.min' => 'Le prix ne peut pas être négatif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'category_id' => 'catégorie',
            'price' => 'prix',
            'stock' => 'stock',
            'description' => 'description',
            'allergens' => 'allergènes',
            'is_spicy' => 'piquant',
            'image' => 'photo',
        ];
    }
}
