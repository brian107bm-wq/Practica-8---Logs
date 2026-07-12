<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class ProductoController extends Controller
{
    /**
     * Mostrar todos los productos.
     */
    public function index()
    {
        return response()->json(Producto::all(), 200);
    }

    /**
     * Crear un producto.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        $producto = Producto::create($request->all());
        return response()->json($producto, 201);
    }

    /**
     * Mostrar un producto.
     */
    public function show(string $id)
    {
        return response()->json(Producto::findOrFail($id), 200);
    }

    /**
     * Actualizar un producto.
     */
    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());
        return response()->json($producto, 200);
    }

    /**
     * Eliminar un producto.
     */
    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);

        AuditoriaService::log(
            'PRODUCTO_ELIMINADO',
            [
                'producto_id' => $producto->id,
                'producto_nombre' => $producto->nombre,
            ]
        );

        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente.'
        ], 200);
    }
}