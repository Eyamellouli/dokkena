<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la route exige déjà une connexion (#[Middleware('auth')])
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Choisissez une note entre 1 et 5.',
            'comment.required' => 'Écrivez quelques mots sur ce plat.',
        ];
    }

    public function attributes(): array
    {
        return ['rating' => 'note', 'comment' => 'commentaire'];
    }
}
