<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seller_id' => [
                \Illuminate\Validation\Rule::requiredIf(
                fn () => $this->user()?->role === \App\Models\User::ADMIN_ROLE
                ),
                'nullable',
                'exists:sellers,id',
            ],
            'category_id' => 'nullable|exists:categories,id',
            'title' => ['required', 'string', 'max:255', 'not_regex:/[<>]/'],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
        ];
    }
}
