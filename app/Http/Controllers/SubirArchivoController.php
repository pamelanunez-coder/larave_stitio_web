<?php

namespace App\Http\Controllers;

use App\Models\ComprobanteJson;
use Illuminate\Http\Request;

class SubirArchivoController extends Controller
{
    /**
     * Muestra la vista para subir comprobante (GET /subir_archivo).
     */
    public function mostrarFormulario(Request $request)
    {
        $mensaje = $request->session()->get('mensaje_archivo');
        $ultimoComprobante = $request->session()->get('ultimo_comprobante');

        return view('vista_subir_archivo', [
            'mensaje' => $mensaje,
            'ultimo_comprobante' => $ultimoComprobante,
        ]);
    }

    /**
     * Procesa la subida del archivo 'comprobante' (POST /subir_archivo).
     */
    public function subir(Request $request)
    {
        $usuario = (string) $request->session()->get('usuario', '');

        // Carpeta destino dentro de public/comprobante/ (equivalente a "comprobante/" en PHP puro)
        $carpetaDestino = public_path('comprobante');

        // Aseguramos que la carpeta public/comprobante exista
        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0775, true);
        }

        $mensaje = null;
        $rutaRelativa = null;

        // Equivalente a: if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK)
        if ($request->hasFile('comprobante') && $request->file('comprobante')->isValid()) {
            $archivo = $request->file('comprobante');

            // Equivalente a: $nombre_original = basename($_FILES['comprobante']['name']);
            $nombreOriginal = basename($archivo->getClientOriginalName());

            // Movemos el archivo temporal a public/comprobante/$nombreOriginal
            if ($archivo->move($carpetaDestino, $nombreOriginal)) {
                // Equivalente a: echo "el archivo se a guardado correctamente";
                $mensaje = 'el archivo se a guardado correctamente';
                $rutaRelativa = 'comprobante/' . $nombreOriginal;

                // Guardamos en sesión y persistimos en database/comprobantes.json
                $request->session()->put('ultimo_comprobante', $rutaRelativa);

                ComprobanteJson::registrar([
                    'usuario' => $usuario,
                    'nombre_original' => $nombreOriginal,
                    'ruta' => $rutaRelativa,
                    'subido_en' => date('Y-m-d H:i:s'),
                ]);
            } else {
                // Equivalente a: echo "hubo error al mover el archivo";
                $mensaje = 'hubo error al mover el archivo';
            }
        } else {
            // Si se envió el formulario sin archivo válido
            $mensaje = 'hubo error al mover el archivo';
        }

        $request->session()->flash('mensaje_archivo', $mensaje);

        // REDIRECCIÓN (comentada según lo pedido):
        // Redirige a /subir_archivo mostrando la vista con el mensaje correspondiente
        return redirect('/subir_archivo');
    }
}