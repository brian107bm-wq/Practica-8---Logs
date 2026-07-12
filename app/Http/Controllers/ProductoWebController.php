<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Services\AuditoriaService;

class ProductoWebController extends Controller
{
    // Mostrar productos
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }


    // Mostrar formulario crear
    public function create()
    {
        return view('productos.create');
    }


    // Guardar producto
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        Producto::create($request->all());
        return redirect()
            ->route('admin.productos.index')
            ->with('mensaje', 'Producto creado correctamente.');
    }


    // Mostrar formulario editar
    public function edit(string $id)
    {
        $producto = Producto::findOrFail($id);
        return view('productos.edit', compact('producto'));
    }


    // Actualizar producto
    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());
        return redirect()
            ->route('admin.productos.index')
            ->with('mensaje', 'Producto actualizado correctamente.');
    }

    // Eliminar producto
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
        return redirect()
            ->route('admin.productos.index')
            ->with('mensaje', 'Producto eliminado correctamente.');
    }
}