<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la route exige déjà une connexion (#[Middleware('auth')])
    }

    public function rules(): array
    {
        return [
            'mode' => ['required', Rule::in(array_keys(Order::MODES))],
            'address' => ['nullable', 'required_if:mode,delivery', 'max:255'],
            'table_number' => ['nullable', 'required_if:mode,dine_in', 'integer', 'between:1,' . Order::TABLES],
            // numéro tunisien : 8 chiffres, avec ou sans +216 et espaces
            'phone' => ['required', 'regex:/^(\+216)?\s?[2-9]\d(\s?\d{3}){2}$/'],
            'note' => ['nullable', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'mode.required' => 'Choisissez la livraison, la commande à emporter ou sur place.',
            'table_number.required_if' => 'Indiquez le numéro de votre table.',
            'table_number.between' => 'Le numéro de table doit être compris entre 1 et :max.',
            'address.required_if' => 'L\'adresse est obligatoire pour une livraison.',
            'phone.regex' => 'Le téléphone doit contenir 8 chiffres, par exemple 22 123 456.',
        ];
    }

    public function attributes(): array
    {
        return ['mode' => 'mode', 'address' => 'adresse', 'table_number' => 'numéro de table', 'phone' => 'téléphone', 'note' => 'remarque'];
    }
}
