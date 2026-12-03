<?php

use App\Http\Controllers\ArchivosController;
use App\Http\Controllers\AuthPanelController;
use App\Http\Controllers\BuscadorController;
use App\Http\Controllers\RifaController;
use App\Http\Controllers\SubirArchivoController;
use Illuminate\Support\Facades\Route;

// RUTA GET /formulario:
// Muestra el formulario de inicio de sesión y genera n1 y n2 en sesión si no existen.
// URL de prueba: http://localhost/laravel_prueba_SW/public/formulario
Route::get('/formulario', [AuthPanelController::class, 'mostrarFormulario']);

// RUTA POST /formulario:
// Recibe usuario, password y captcha, valida contra database/usuarios.json y guarda la sesión.
// URL de prueba (envío del formulario): http://localhost/laravel_prueba_SW/public/formulario
Route::post('/formulario', [AuthPanelController::class, 'iniciarSesion']);

// RUTA GET /panel (protegida por middleware 'sesion.usuario'):
// Solo permite entrar si existe 'usuario' en sesión; de lo contrario redirige a /formulario.
// URL de prueba: http://localhost/laravel_prueba_SW/public/panel
Route::get('/panel', [AuthPanelController::class, 'mostrarPanel'])
    ->middleware('sesion.usuario');

// RUTA GET /cerrar_sesion:
// Cierra/destruye la sesión y muestra la vista con el enlace para volver al login.
// URL de prueba: http://localhost/laravel_prueba_SW/public/cerrar_sesion
Route::get('/cerrar_sesion', [AuthPanelController::class, 'cerrarSesion']);


// RUTA GET /rifa (protegida por middleware 'sesion.usuario'):
// Muestra la vista de reserva de rifa con los números y total actuales.
// URL de prueba: http://localhost/laravel_prueba_SW/public/rifa
Route::get('/rifa', [RifaController::class, 'mostrarRifa'])
    ->middleware('sesion.usuario');

// RUTA POST /rifa (protegida por middleware 'sesion.usuario'):
// Calcula el total (n_rifa * 2000), guarda en sesión y persiste en database/rifa.json.
// URL de prueba (envío del formulario): http://localhost/laravel_prueba_SW/public/rifa
Route::post('/rifa', [RifaController::class, 'guardarRifa'])
    ->middleware('sesion.usuario');

// RUTA GET /buscador (protegida por middleware 'sesion.usuario'):
// Busca participantes en database/participantes.json según grupo_alfa, nombre, apellido y ciudad.
// URL de prueba: http://localhost/laravel_prueba_SW/public/buscador
Route::get('/buscador', [BuscadorController::class, 'index'])
    ->middleware('sesion.usuario');

// RUTA GET /subir_archivo (protegida por middleware 'sesion.usuario'):
// Muestra la vista para seleccionar y subir el archivo 'comprobante'.
// URL de prueba: http://localhost/laravel_prueba_SW/public/subir_archivo
Route::get('/subir_archivo', [SubirArchivoController::class, 'mostrarFormulario'])
    ->middleware('sesion.usuario');

// RUTA POST /subir_archivo (protegida por middleware 'sesion.usuario'):
// Guarda el archivo en public/comprobante/, registra en database/comprobantes.json y actualiza sesión.
// URL de prueba (envío del formulario): http://localhost/laravel_prueba_SW/public/subir_archivo
Route::post('/subir_archivo', [SubirArchivoController::class, 'subir'])
    ->middleware('sesion.usuario');

// RUTA GET /archivos (protegida por middleware 'sesion.usuario'):
// Lista los comprobantes en public/comprobante y sincroniza con database/comprobantes.json.
// URL de prueba: http://localhost/laravel_prueba_SW/public/archivos
Route::get('/archivos', [ArchivosController::class, 'index'])
    ->middleware('sesion.usuario');