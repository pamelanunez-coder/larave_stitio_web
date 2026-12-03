<?php

namespace App\Models;

class UsuarioJson{
    /**
     * Ruta absoluta hacia el archivo JSON dentro de la carpeta database/
     */
    protected static function rutaJson(): string{
        // database_path() devuelve la ruta completa a la carpeta /database del proyecto Laravel
        return database_path('usuarios.json');
    }

    /**
     * Lee y decodifica todos los usuarios almacenados en database/usuarios.json
     *
     * @return array<int, array<string, string>>
     */
    public static function obtenerTodos(): array
    {
        $ruta = self::rutaJson();

        // Si el archivo no existe todavía, devolvemos un arreglo vacío para evitar errores
        if (!file_exists($ruta)) {
            return [];
        }

        // Leemos el contenido del JSON como texto
        $contenido = file_get_contents($ruta);

        // Convertimos el JSON a un arreglo asociativo de PHP
        $datos = json_decode($contenido, true);

        // Si el JSON está vacío o mal formado, devolvemos arreglo vacío
        return is_array($datos) ? $datos : [];
    }

    /**
     * Verifica si existe un usuario con esa contraseña en el archivo JSON
     */
    public static function validarCredenciales(string $usuario, string $password): bool
    {
        $usuarios = self::obtenerTodos();

        foreach ($usuarios as $item) {
            $usuarioJson = $item['usuario'] ?? '';
            $passwordJson = $item['password'] ?? '';

            // Comparamos usuario y contraseña tal como en la lógica original
            if ($usuarioJson === $usuario && $passwordJson === $password) {
                return true;
            }
        }

        return false;
    }
}