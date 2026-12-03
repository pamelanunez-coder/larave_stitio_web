<?php

namespace App\Http\Controllers;

use App\Models\ParticipanteJson;
use Illuminate\Http\Request;

class BuscadorController extends Controller{
    /**
     * Procesa la búsqueda por GET y muestra la vista del buscador (GET /buscador).
     */
    public function index(Request $request){
        // Equivalente a $_GET['grupo_alfa'], $_GET['nombre'], $_GET['apellido'], $_GET['ciudad']
        $grupoAlfa = $request->query('grupo_alfa');
        $nombre = $request->query('nombre');
        $apellido = $request->query('apellido');
        $ciudad = $request->query('ciudad');

        $mensaje = null;
        $encontrado = null;

        // Solo evaluamos si se envió al menos un parámetro de búsqueda en la URL (GET)
        $hayBusqueda = $request->hasAny(['grupo_alfa', 'nombre', 'apellido', 'ciudad']);

        if ($hayBusqueda) {
            $encontrado = ParticipanteJson::buscar(
                $grupoAlfa,
                $nombre,
                $apellido,
                $ciudad
            );

            // Guardamos la última búsqueda en sesión para mantener persistencia en la sesión actual
            $request->session()->put('ultima_busqueda_participante', [
                'grupo_alfa' => (string) $grupoAlfa,
                'nombre' => (string) $nombre,
                'apellido' => (string) $apellido,
                'ciudad' => (string) $ciudad,
                'encontrado' => $encontrado,
            ]);

            // Mensajes iguales a tu buscador.php original:
            // "participante encontrado" / "Participante no encontrado"
            if ($encontrado) {
                $mensaje = 'participante encontrado';
            } else {
                $mensaje = 'Participante no encontrado';
            }
        }

        // REDIRECCIÓN (comentada según lo pedido):
        // Si en algún momento quisieras redirigir a otra ruta tras buscar, sería por ejemplo:
        // return redirect('/buscador')->with('mensaje', $mensaje);

        return view('buscador', [
            'grupo_alfa' => (string) ($grupoAlfa ?? ''),
            'nombre' => (string) ($nombre ?? ''),
            'apellido' => (string) ($apellido ?? ''),
            'ciudad' => (string) ($ciudad ?? ''),
            'mensaje' => $mensaje,
            'encontrado' => $encontrado,
        ]);
    }
}