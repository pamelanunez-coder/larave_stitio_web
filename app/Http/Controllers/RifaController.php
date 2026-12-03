<?php

namespace App\Http\Controllers;

use App\Models\RifaJson;
use Illuminate\Http\Request;

class RifaController extends Controller
{
    /**
     * Muestra la vista de reserva de rifa (GET /rifa).
     */
    public function mostrarRifa(Request $request)
    {
        $usuario = (string) $request->session()->get('usuario', '');

        // Si ya existe en sesión, usamos la sesión; si no, intentamos recuperar desde database/rifa.json
        if ($request->session()->has('n_rifa') && $request->session()->has('total_rifa')) {
            $nRifa = (int) $request->session()->get('n_rifa', 0);
            $total = (int) $request->session()->get('total_rifa', 0);
        } else {
            $reservaJson = RifaJson::obtenerReservaUsuario($usuario);
            $nRifa = $reservaJson['n_rifa'];
            $total = $reservaJson['total'];

            // Sincronizamos también en sesión por compatibilidad con la lógica original
            $request->session()->put('n_rifa', $nRifa);
            $request->session()->put('total_rifa', $total);
        }

        return view('rifa_vista', [
            'n_rifa' => $nRifa,
            'total' => $total,
            'precio_unitario' => RifaJson::PRECIO_UNITARIO,
        ]);
    }

    /**
     * Procesa el formulario POST de reserva de rifa (POST /rifa).
     */
    public function guardarRifa(Request $request)
    {
        $usuario = (string) $request->session()->get('usuario', '');

        // Equivalente a: if (isset($_POST['n_rifa'])) { $n_rifa = (int)$_POST['n_rifa']; ... }
        $nRifa = (int) $request->input('n_rifa', 0);

        // Calculamos total y persistimos en database/rifa.json
        $resultado = RifaJson::guardarReservaUsuario($usuario, $nRifa);

        // Equivalente a:
        // $_SESSION['n_rifa'] = $n_rifa;
        // $_SESSION['total_rifa'] = $total;
        $request->session()->put('n_rifa', $resultado['n_rifa']);
        $request->session()->put('total_rifa', $resultado['total']);

        // REDIRECCIÓN (comentada según lo pedido):
        // Redirige de vuelta a /rifa para evitar reenviar el formulario al actualizar (F5)
        return redirect('/rifa');
    }
}