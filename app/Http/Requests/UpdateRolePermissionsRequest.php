<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRolePermissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // l'accès est déjà contrôlé par permission:role.manage
    }

    public function rules(): array
    {
        return [
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,name'],
        ];
    }

    public function attributes(): array
    {
        return ['permissions' => 'permissions', 'permissions.*' => 'permission'];
    }
}
