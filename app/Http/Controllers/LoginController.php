<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mostrar formulario de inicio de sesión
    public function mostrar()
    {
        return view('auth.login');
    }

    // Validar acceso
    public function ingresar(Request $request)
    {
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();

            if (Auth::user()->rol === 'Administrador') {
                return redirect('/admin');
            }

            if (Auth::user()->rol === 'Vendedor') {
                return redirect('/vendedor');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'El usuario no tiene un rol autorizado.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos.',
        ])->onlyInput('email');
    }

    // Cerrar sesión
    public function salir(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/inicio');
    }
}