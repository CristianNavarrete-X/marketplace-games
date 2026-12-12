<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {}

    // Consultar todos los pedidos
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderService->getAll()
        ], 200);
    }

    // Crear un pedido
    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->create(
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Pedido realizado correctamente',
            'data' => $order
        ], 201);
    }

    // Consultar un pedido
    public function show($id)
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderService->getById(
                (int) $id,
                request()->user()
            )
        ], 200);
    }

    // Actualizar el estado de un pedido
    public function update(UpdateOrderRequest $request, $id)
    {
        $order = $this->orderService->updateStatus(
            (int) $id,
            $request->validated()['status']
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Estado del pedido actualizado correctamente',
            'data' => $order
        ], 200);
    }
}
