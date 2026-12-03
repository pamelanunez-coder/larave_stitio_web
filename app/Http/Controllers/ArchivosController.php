<?php

namespace App\Http\Controllers;

use App\Models\ComprobanteJson;
use Illuminate\Http\Request;

class ArchivosController extends Controller
{
    /**
     * Lista los comprobantes disponibles en public/comprobante (GET /archivos).
     */
    public function index(Request $request)
    {
        $usuario = (string) $request->session()->get('usuario', '');

        // Obtenemos los archivos escaneados y sincronizados con database/comprobantes.json
        $archivos = ComprobanteJson::listarArchivos($usuario);

        // Guardamos en sesión la cantidad de comprobantes consultados
        $request->session()->put('total_archivos_vistos', count($archivos));

        // REDIRECCIÓN (comentada según lo pedido):
        // Si en algún momento quisieras redirigir al panel o al formulario, sería por ejemplo:
        // return redirect('/panel');

        return view('archivos', [
            'archivos' => $archivos,
        ]);
    }
}