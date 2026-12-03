<?php

namespace App\Models;

class RifaJson
{
    // Precio unitario igual que en tu rifa.php original ($precio_unitario = 2000)
    public const PRECIO_UNITARIO = 2000;

    /**
     * Ruta absoluta hacia database/rifa.json
     */
    protected static function rutaJson(): string
    {
        return database_path('rifa.json');
    }

    /**
     * Lee el contenido de database/rifa.json y asegura su estructura base.
     *
     * @return array<string, mixed>
     */
    public static function leerDatos(): array
    {
        $ruta = self::rutaJson();

        $estructuraBase = [
            'precio_unitario' => self::PRECIO_UNITARIO,
            'reservas_por_usuario' => [],
        ];

        if (!file_exists($ruta)) {
            return $estructuraBase;
        }

        $contenido = file_get_contents($ruta);
        $datos = json_decode($contenido, true);

        if (!is_array($datos)) {
            return $estructuraBase;
        }

        $datos['precio_unitario'] = (int) ($datos['precio_unitario'] ?? self::PRECIO_UNITARIO);
        $datos['reservas_por_usuario'] = is_array($datos['reservas_por_usuario'] ?? null)
            ? $datos['reservas_por_usuario']
            : [];

        return $datos;
    }

    /**
     * Obtiene la reserva guardada en database/rifa.json para un usuario dado.
     *
     * @return array{n_rifa: int, total: int}
     */
    public static function obtenerReservaUsuario(string $usuario): array
    {
        $datos = self::leerDatos();
        $reserva = $datos['reservas_por_usuario'][$usuario] ?? null;

        if (!is_array($reserva)) {
            return [
                'n_rifa' => 0,
                'total' => 0,
            ];
        }

        $nRifa = (int) ($reserva['n_rifa'] ?? 0);
        $precio = (int) ($datos['precio_unitario'] ?? self::PRECIO_UNITARIO);
        $total = (int) ($reserva['total'] ?? ($nRifa * $precio));

        return [
            'n_rifa' => $nRifa,
            'total' => $total,
        ];
    }

    /**
     * Calcula el total y guarda la reserva en database/rifa.json para persistencia.
     *
     * @return array{n_rifa: int, total: int}
     */
    public static function guardarReservaUsuario(string $usuario, int $nRifa): array
    {
        // Evitamos números negativos manteniendo el comportamiento min="0"
        $nRifaNormalizado = max(0, $nRifa);

        $datos = self::leerDatos();
        $precioUnitario = (int) ($datos['precio_unitario'] ?? self::PRECIO_UNITARIO);

        // Equivalente a: $total = $n_rifa * $precio_unitario;
        $total = $nRifaNormalizado * $precioUnitario;

        $datos['reservas_por_usuario'][$usuario] = [
            'n_rifa' => $nRifaNormalizado,
            'total' => $total,
            'actualizado_en' => date('Y-m-d H:i:s'),
        ];

        // Guardamos con JSON_PRETTY_PRINT para que sea fácil de leer y revisar en database/rifa.json
        file_put_contents(
            self::rutaJson(),
            json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return [
            'n_rifa' => $nRifaNormalizado,
            'total' => $total,
        ];
    }
}