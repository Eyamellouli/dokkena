<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // formulaire public
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'max:150'],
            'message' => ['required', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nom', 'email' => 'e-mail', 'subject' => 'sujet', 'message' => 'message'];
    }
}
