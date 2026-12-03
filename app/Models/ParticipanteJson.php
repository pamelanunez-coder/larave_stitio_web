<?php

namespace App\Models;

class ParticipanteJson{
    /**
     * Ruta absoluta hacia database/participantes.json
     */
    protected static function rutaJson(): string{
        return database_path('participantes.json');
    }

    /**
     * Lee y decodifica todos los participantes almacenados en database/participantes.json
     *
     * @return array<int, array<string, string>>
     */
    public static function obtenerTodos(): array{
        $ruta = self::rutaJson();

        if (!file_exists($ruta)) {
            return [];
        }

        $contenido = file_get_contents($ruta);
        $datos = json_decode($contenido, true);

        return is_array($datos) ? $datos : [];
    }

    /**
     * Busca si existe un participante que coincida en grupo_alfa, nombre, apellido y ciudad.
     * Mantiene la misma lógica del foreach de buscador.php.
     */
    public static function buscar(
        ?string $grupoAlfa,
        ?string $nombre,
        ?string $apellido,
        ?string $ciudad
    ): bool {
        $participantes = self::obtenerTodos();

        foreach ($participantes as $u) {
            $uGrupo = $u['grupo_alfa'] ?? '';
            $uNombre = $u['nombre'] ?? '';
            $uApellido = $u['apellido'] ?? '';
            $uCiudad = $u['ciudad'] ?? '';

            if (
                $uGrupo === (string) $grupoAlfa &&
                $uNombre === (string) $nombre &&
                $uApellido === (string) $apellido &&
                $uCiudad === (string) $ciudad
            ) {
                return true;
            }
        }

        return false;
    }
}