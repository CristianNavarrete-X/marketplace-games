<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // Permitir la solicitud
    public function authorize(): bool
    {
        return true;
    }

    // Validar las credenciales
    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string'
        ];
    }
}
