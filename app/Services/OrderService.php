<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class OrderService
{
    // Consultar todos los pedidos
    public function getAll()
    {
        return Order::with('products')->get();
    }


    // Consultar un pedido por su ID
    public function getById(int $id, User $user)
    {
        $order = Order::with('products')->find($id);

        if (!$order) {
            abort(404, 'Pedido no encontrado');
        }

    // Verificar que el pedido pertenezca al usuario
        if (
            $user->role !== User::ADMIN_ROLE &&
            $order->user_id !== $user->id
        ) {
            abort(403, 'No puedes consultar pedidos de otro usuario');
        }

    return $order;
    }


    // Crear un pedido y descontar el inventario
    public function create(array $data, User $user)
    {
        return DB::transaction(function () use ($data, $user) {
            $totalAmount = 0;
            $itemsToAttach = [];

            foreach ($data['items'] as $item) {

                // Bloquear el producto mientras se procesa la compra
                $product = Product::lockForUpdate()
                    ->findOrFail($item['product_id']);

                // Comprobar que exista suficiente stock
                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente para {$product->title}"
                    ]);
                }

                // Descontar las existencias
                $product->decrement('stock', $item['quantity']);

                // Calcular el subtotal
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;

                $itemsToAttach[$product->id] = [
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price
                ];
            }

            // Registrar el pedido
            
             $order = Order::create([
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'total_amount' => $totalAmount,
                'status' => 'completed'
           ]);


            // Asociar los productos al pedido
            $order->products()->attach($itemsToAttach);

            return $order->load('products');
        });
    }


    // Actualizar el estado de un pedido
    public function updateStatus(int $id, string $newStatus)
    {
        return DB::transaction(function () use ($id, $newStatus) {

            // Buscar y bloquear el pedido
            $order = Order::lockForUpdate()->findOrFail($id);

            // Evitar reactivar pedidos cancelados
            if ($order->status === 'cancelled' && $newStatus !== 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'No se puede reactivar un pedido cancelado'
                ]);
            }

            // Evitar regresar un pedido completado a pendiente
            if ($order->status === 'completed' && $newStatus === 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Un pedido completado no puede volver a pendiente'
                ]);
            }

            // Devolver el inventario al cancelar
            if ($newStatus === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->products as $product) {
                    Product::whereKey($product->id)
                        ->increment('stock', $product->pivot->quantity);
                }
            }

            // Actualizar el estado
            $order->update([
                'status' => $newStatus
            ]);

            return $order->load('products');
        });
    }


}
