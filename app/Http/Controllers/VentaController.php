<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VentaController extends Controller
{
    // Mostrar las ventas
    public function index()
    {
        $ventas = Venta::with('usuario')
            ->latest()
            ->get();

        return view('vendedor.ventas.index', compact('ventas'));
    }

    // Mostrar formulario de nueva venta
    public function crear()
    {
        $productos = Producto::where('disponible', true)
            ->orderBy('nombre')
            ->get();

        return view('vendedor.ventas.crear', compact('productos'));
    }

    // Registrar una venta
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|integer|distinct|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1|max:1000',
            'metodo_pago' => 'required|in:Efectivo,QR',
        ]);

        $venta = DB::transaction(function () use ($datos) {

            $ids = collect($datos['productos'])
                ->pluck('producto_id');

            $productos = Producto::whereIn('id', $ids)
                ->where('disponible', true)
                ->get()
                ->keyBy('id');

            if ($productos->count() !== $ids->count()) {
                throw new \RuntimeException(
                    'Uno o más productos no están disponibles.'
                );
            }

            $total = 0;

            foreach ($datos['productos'] as $item) {
                $producto = $productos[$item['producto_id']];
                $total += $producto->precio * $item['cantidad'];
            }

            $venta = Venta::create([
                'numero_venta' => 'VTA-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'total' => $total,
                'metodo_pago' => $datos['metodo_pago'],
                'user_id' => auth()->id(),
            ]);

            foreach ($datos['productos'] as $item) {
                $producto = $productos[$item['producto_id']];
                $cantidad = $item['cantidad'];

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $producto->precio * $cantidad,
                ]);
            }

            return $venta;
        });

        return redirect()
            ->route('ventas.comprobante', $venta->id)
            ->with('success', 'Venta registrada correctamente.');
    }

    // Mostrar comprobante
    public function comprobante($id)
    {
        $venta = Venta::with(['usuario', 'detalles.producto'])
            ->findOrFail($id);

        return view('vendedor.ventas.comprobante', compact('venta'));
    }
}