<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Services\ProductService;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
   public function __construct(
    private ProductService $productService
    ) {}

    // Consultar productos disponibles
    public function index()
    {
        $products = $this->productService->getAll();

        return response()->json([
            'status' => 'success',
            'data' => $products
        ], 200);
    }



    // Crear un producto
    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->create(
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Producto publicado con éxito',
            'data' => $product
        ], 201);
    }


    public function show($id)
    {
        $product = Product::with(['seller', 'category'])->find($id);

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $product
        ], 200);
    }

    

    // Actualizar un producto
    public function update(UpdateProductRequest $request, $id)
    {
        $product = $this->productService->update(
            (int) $id,
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Producto actualizado correctamente',
            'data' => $product
        ], 200);
    }


    

}