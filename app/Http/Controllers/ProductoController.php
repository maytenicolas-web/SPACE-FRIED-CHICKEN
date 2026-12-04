<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        $productos = Producto::all();

        return view('admin.productos.index', compact('productos'));
    }

    // Mostrar formulario para registrar
    public function crear()
    {
        return view('admin.productos.crear');
    }

    // Guardar producto
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0.01|max:999999.99',
            'imagen' => 'nullable|string|max:255',
            'disponible' => 'required|boolean',
        ]);

        Producto::create($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    // Mostrar formulario para modificar
    public function editar($id)
    {
        $producto = Producto::findOrFail($id);

        return view('admin.productos.editar', compact('producto'));
    }

    // Actualizar producto
    public function actualizar(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0.01|max:999999.99',
            'imagen' => 'nullable|string|max:255',
            'disponible' => 'required|boolean',
        ]);

        $producto->update($datos);

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar producto
    public function eliminar($id)
    {
        $producto = Producto::findOrFail($id);

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}