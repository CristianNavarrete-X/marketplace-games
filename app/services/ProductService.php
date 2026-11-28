<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Services;

use App\Models\Product;
use App\Models\User;

class ProductService
{
    // Consultar productos disponibles
    public function getAll()
    {
        return Product::with(['seller', 'category'])
            ->where('stock', '>', 0)
            ->get();
    }

    // Consultar un producto por su ID
    public function getById(int $id)
    {
        return Product::with(['seller', 'category'])
            ->findOrFail($id);
    }

        public function create(array $data, User $user)
    {
        // El vendedor solo puede publicar en su tienda
        if ($user->role === User::SELLER_ROLE) {
            $seller = $user->seller;

            if (!$seller) {
                abort(403, 'No tienes una tienda registrada');
            }

            $data['seller_id'] = $seller->id;
        }

        return Product::create($data);
    }

    // Actualizar un producto
    public function update(int $id, array $data, User $user)
    {
        $product = Product::findOrFail($id);

        // Comprobar que el vendedor sea dueño del producto
        if ($user->role === User::SELLER_ROLE) {
            if (!$user->seller || $product->seller_id !== $user->seller->id) {
                abort(403, 'No puedes modificar productos de otro vendedor');
            }

            // Impedir cambiar el vendedor del producto
            unset($data['seller_id']);
        }

        $product->update($data);

        return $product->fresh();
    }

}
