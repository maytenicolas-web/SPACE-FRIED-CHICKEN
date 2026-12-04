<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $fechaInicio = $request->fecha_inicio ?? now()->startOfMonth()->toDateString();
        $fechaFin = $request->fecha_fin ?? now()->toDateString();

        $ventas = Venta::with(['usuario', 'detalles.producto'])
            ->whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin)
            ->latest()
            ->get();

        $totalVentas = $ventas->count();
        $ingresos = $ventas->sum('total');

        $pagos = Venta::select('metodo_pago', DB::raw('SUM(total) as monto'))
            ->whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin)
            ->groupBy('metodo_pago')
            ->get();

        return view('admin.reportes.index', compact(
            'ventas',
            'totalVentas',
            'ingresos',
            'pagos',
            'fechaInicio',
            'fechaFin'
        ));
    }
}