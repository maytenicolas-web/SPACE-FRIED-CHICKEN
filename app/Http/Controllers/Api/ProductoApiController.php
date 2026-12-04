<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoApiController extends Controller
{
    public function index()
    {
        return response()->json(Producto::all());
    }

    public function show($id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['mensaje' => 'No encontrado'], 404);
        }

        return response()->json($producto);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0.01',
            'imagen' => 'nullable|string|max:255',
            'disponible' => 'required|boolean',
        ]);

        $producto = Producto::create($datos);

        return response()->json(['producto' => $producto], 201);
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['mensaje' => 'No encontrado'], 404);
        }

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:100',
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'sometimes|required|numeric|min:0.01',
            'imagen' => 'nullable|string|max:255',
            'disponible' => 'sometimes|required|boolean',
        ]);

        $producto->update($datos);

        return response()->json(['producto' => $producto]);
    }

    public function destroy($id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json(['mensaje' => 'No encontrado'], 404);
        }

        $producto->delete();

        return response()->json(['mensaje' => 'Producto eliminado']);
    }
}