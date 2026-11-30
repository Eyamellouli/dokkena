<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AskAnsahniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ouvert aux visiteurs, limité par throttle sur la route
    }

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'question.required' => 'Dites à Ansahni ce dont vous avez envie.',
            'question.min' => 'Donnez un peu plus de détails (au moins 5 caractères).',
        ];
    }

    public function attributes(): array
    {
        return ['question' => 'demande'];
    }
}
