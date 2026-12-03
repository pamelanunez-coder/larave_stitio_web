<?php

namespace App\Http\Controllers;

use App\Models\UsuarioJson;
use Illuminate\Http\Request;

class AuthPanelController extends Controller
{
    /**
     * Genera n1 y n2 en sesión si aún no están definidos (igual que en index.php).
     */
    protected function asegurarCaptchaEnSesion(Request $request): void
    {
        if (!$request->session()->has('n1') || !$request->session()->has('n2')) {
            // rand(1, 9) igual que en tu index.php original
            $request->session()->put('n1', rand(1, 9));
            $request->session()->put('n2', rand(1, 9));
        }
    }

    /**
     * Regenera ambos números del captcha en sesión.
     */
    protected function regenerarCaptchaEnSesion(Request $request): void
    {
        $request->session()->put('n1', rand(1, 9));
        $request->session()->put('n2', rand(1, 9));
    }

    /**
     * Muestra el formulario de inicio de sesión (GET /formulario).
     */
    public function mostrarFormulario(Request $request)
    {
        // Asegura que existan n1 y n2 en sesión para mostrar "¿cuanto es n1+n2?="
        $this->asegurarCaptchaEnSesion($request);

        $n1 = $request->session()->get('n1');
        $n2 = $request->session()->get('n2');

        // Retorna la vista resources/views/formulario.blade.php
        return view('formulario', [
            'n1' => $n1,
            'n2' => $n2,
        ]);
    }

    /**
     * Procesa el envío del formulario de login (POST /formulario).
     */
    public function iniciarSesion(Request $request)
    {
        // Asegura que n1 y n2 existan antes de sumar
        $this->asegurarCaptchaEnSesion($request);

        // Equivalente a $_POST['usuario'] ?? '', $_POST['password'] ?? '', $_POST['captcha'] ?? ''
        $usuario = (string) $request->input('usuario', '');
        $password = (string) $request->input('password', '');
        $captchaUsuario = $request->input('captcha', '');

        $n1 = (int) $request->session()->get('n1');
        $n2 = (int) $request->session()->get('n2');

        // Equivalente a: $suma = $_SESSION['n1'] + $_SESSION['n2'];
        $suma = $n1 + $n2;

        // Validamos usuario y contraseña en database/usuarios.json + suma del captcha
        $credencialesValidas = UsuarioJson::validarCredenciales($usuario, $password);
        $captchaValido = is_numeric($captchaUsuario) && ((int) $captchaUsuario === $suma);

        if ($credencialesValidas && $captchaValido) {
            // Equivalente a: $_SESSION['usuario'] = $usuario; // guardamos la sesion
            $request->session()->put('usuario', $usuario);

            // Equivalente a: unset($_SESSION['n1'], $_SESSION['n2']); //limpia las variables
            $request->session()->forget(['n1', 'n2']);

            // REDIRECCIÓN (comentada según lo pedido):
            // Envía al usuario autenticado hacia la ruta /panel
            return redirect('/panel');
        }

        // Si algo falla, regeneramos el captcha y volvemos al formulario con el mensaje de error
        $this->regenerarCaptchaEnSesion($request);

        // REDIRECCIÓN (comentada según lo pedido):
        // Regresa a /formulario conservando 'usuario' (sin devolver 'password') y mostrando 'error'
        return redirect('/formulario')
            ->withInput($request->only('usuario'))
            ->with('error', 'usuario, contraseña o suma incorrectos.');
    }

    /**
     * Muestra el panel principal protegido por middleware (GET /panel).
     */
    public function mostrarPanel(Request $request)
    {
        $usuario = $request->session()->get('usuario');

        return view('panel', [
            'usuario' => $usuario,
        ]);
    }

    /**
     * Destruye la sesión actual y muestra la vista de cierre de sesión (GET o POST /cerrar_sesion).
     */
    public function cerrarSesion(Request $request)
    {
        // Equivalente a session_destroy() en PHP puro:
        // invalida la sesión actual y borra sus datos
        $request->session()->invalidate();

        // Regenera el token CSRF para evitar reutilización
        $request->session()->regenerateToken();

        // REDIRECCIÓN (comentada según lo pedido):
        // Si quisieras redirigir directo al login en vez de mostrar la vista 'cerrar_sesion', sería:
        // return redirect('/formulario');

        // Muestra la vista resources/views/cerrar_sesion.blade.php con el enlace para volver al login
        return view('cerrar_sesion');
    }
}