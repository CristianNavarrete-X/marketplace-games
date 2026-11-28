<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    // Validar usuario y generar token
    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'Correo o contraseña incorrectos'
            ]);
        }

        $token = $user->createToken('marketplace-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    // Cerrar sesión
    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }
}
