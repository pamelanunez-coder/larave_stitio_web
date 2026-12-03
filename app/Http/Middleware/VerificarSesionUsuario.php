<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarSesionUsuario{
      
    public function handle(Request $request, Closure $next): Response{
        // Equivalente a: if (!isset($_SESSION['usuario']))
        // Usamos la sesión de Laravel ($request->session() o session())
        if (!$request->session()->has('usuario')) {
            // REDIRECCIÓN (comentada según lo pedido):
            // Redirige de vuelta al formulario de login si no hay usuario en sesión
            return redirect('/formulario')->with('error', 'Debes iniciar sesión primero.');
        }

        // Si existe 'usuario' en sesión, deja pasar la petición hacia el panel
        return $next($request);
    }
}
?>
