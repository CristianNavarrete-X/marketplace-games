<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seller_id' => [
                'sometimes',
                Rule::prohibitedIf(
                    fn () => $this->user()?->role !== User::ADMIN_ROLE
                ),
                'exists:sellers,id',
            ],
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'title' => ['sometimes', 'required', 'string', 'max:255', 'not_regex:/[<>]/'],
            'description' => 'sometimes|nullable|string',
            'price' => 'sometimes|required|numeric|min:0.01',
            'stock' => 'sometimes|required|integer|min:0',
        ];
    }
}
