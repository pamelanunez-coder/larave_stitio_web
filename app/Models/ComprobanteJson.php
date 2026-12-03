<?php

namespace App\Models;

class ComprobanteJson
{
    /**
     * Ruta absoluta hacia database/comprobantes.json
     */
    protected static function rutaJson(): string
    {
        return database_path('comprobantes.json');
    }

    /**
     * Lee todos los comprobantes registrados en database/comprobantes.json.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function obtenerTodos(): array
    {
        $ruta = self::rutaJson();

        if (!file_exists($ruta)) {
            return [];
        }

        $contenido = file_get_contents($ruta);
        $datos = json_decode($contenido, true);

        return is_array($datos) ? $datos : [];
    }

    /**
     * Registra un nuevo comprobante subido en database/comprobantes.json.
     *
     * @param array<string, mixed> $registro
     */
    public static function registrar(array $registro): void
    {
        $registros = self::obtenerTodos();
        $registros[] = $registro;

        file_put_contents(
            self::rutaJson(),
            json_encode($registros, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Escanea public/comprobante (como array_diff(scandir(...), ['.', '..']) en archivos.php)
     * y devuelve el listado con su nombre y URL pública, sincronizando también database/comprobantes.json.
     *
     * @return array<int, array{nombre: string, ruta_relativa: string, url: string}>
     */
    public static function listarArchivos(string $usuarioActual = ''): array
    {
        $carpetaDestino = public_path('comprobante');

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0775, true);
        }

        // Equivalente a: $archivos = array_diff(scandir($carpeta_destino), array('.', '..'));
        $escaneados = array_diff(scandir($carpetaDestino), ['.', '..']);

        $archivos = [];
        $registrosJson = self::obtenerTodos();
        $nombresEnJson = array_column($registrosJson, 'nombre_original');
        $huboCambiosJson = false;

        foreach ($escaneados as $archivo) {
            $rutaFisica = $carpetaDestino . DIRECTORY_SEPARATOR . $archivo;

            if (is_file($rutaFisica)) {
                $rutaRelativa = 'comprobante/' . $archivo;

                $archivos[] = [
                    'nombre' => $archivo,
                    'ruta_relativa' => $rutaRelativa,
                    'url' => asset($rutaRelativa),
                ];

                // Si el archivo existe en la carpeta pero no estaba en database/comprobantes.json, lo persistimos
                if (!in_array($archivo, $nombresEnJson, true)) {
                    $registrosJson[] = [
                        'usuario' => $usuarioActual !== '' ? $usuarioActual : 'sistema',
                        'nombre_original' => $archivo,
                        'ruta' => $rutaRelativa,
                        'subido_en' => date('Y-m-d H:i:s'),
                    ];
                    $nombresEnJson[] = $archivo;
                    $huboCambiosJson = true;
                }
            }
        }

        if ($huboCambiosJson) {
            file_put_contents(
                self::rutaJson(),
                json_encode($registrosJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );
        }

        return $archivos;
    }
}