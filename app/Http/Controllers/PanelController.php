<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PanelController extends Controller
{
    // Panel del administrador
    public function administrador()
    {
        if (auth()->user()->rol !== 'Administrador') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        return view('admin.panel');
    }

    // Panel del vendedor
    public function vendedor()
    {
        if (auth()->user()->rol !== 'Vendedor') {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        return view('vendedor.panel');
    }
}