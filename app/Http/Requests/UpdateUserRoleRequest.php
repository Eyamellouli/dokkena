<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // le rôle doit exister : pas d'élévation de droits par un formulaire forgé
            'role' => ['required', 'exists:roles,name'],
        ];
    }

    public function attributes(): array
    {
        return ['role' => 'rôle'];
    }
}
