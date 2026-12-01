<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index()
    {
        if (session()->has('usuario')) {
            return redirect('/panel');
        }

        //captcha
        if (!session()->has('n1') || !session()->has('n2')) {
            session(['n1' => rand(1,9)]);
            session(['n2' => rand(1,9)]);
        }

        $usuario = "";
        $error = "";

        return view('formulario', [
            'usuario' => $usuario,
            'error' => $error,
            'n1' => session('n1'),
            'n2' => session('n2'),
        ]);
    }

    public function login(Request $request)
    {
        if (session()->has('usuario')) {
            return redirect('/panel');
        }

        $usuario = $request->input('usuario') ?? '';
        $password = $request->input('password') ?? '';
        $captcha_usuario = $request->input('captcha') ?? '';

        $suma = session('n1') + session('n2');

        if ($usuario == "userupla" && $password == "upla123" && (int)$captcha_usuario === $suma) {
            session(['usuario' => $usuario]); // guardamos la sesion
            session()->forget(['n1', 'n2']); //limpia las variables
            return redirect('/panel');
        } else {
            $error = "usuario, contraseña o suma incorrectos.";
            session(['n1' => rand(1,9)]);
            session(['n2' => rand(1,9)]);
        }

        return view('formulario', [
            'usuario' => $usuario,
            'error' => $error,
            'n1' => session('n1'),
            'n2' => session('n2'),
        ]);
    }
}