<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Cierre de sesión de compradores de la tienda (el ingreso es el modal IngresoComprador) */
class CompradorAuthController extends Controller
{
    public function logout(Request $request)
    {
        Auth::guard('comprador')->logout();
        // No se invalida toda la sesión: un distribuidor podría estar logueado en el mismo navegador
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', ['message' => 'Cerraste sesión.', 'type' => 'success']);
    }
}
