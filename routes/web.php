<?php
// definimos las rutas 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', [LoginController::class, 'index']);
Route::post('/', [LoginController::class, 'login']);

Route::get('/panel', function () {
    if (!session()->has('usuario')) {
        return redirect('/');
    }
    return 'Panel';
});