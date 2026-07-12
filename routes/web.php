<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeguridadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoWebController;

Route::get('/', function () {
    return view('welcome');
});

Route::match(['get', 'post'], '/comentarios', function (Request $request) {

    if ($request->isMethod('post')) {

        $request->validate([
            'nombre' => 'required|max:100',
            'comentario' => 'required|max:500',
        ]);

        session([
            'nombre' => $request->nombre,
            'comentario' => $request->comentario,
        ]);

        return back()->with('mensaje', 'Comentario guardado correctamente.');
    }

    return view('comentarios', [
        'nombre' => session('nombre'),
        'comentario' => session('comentario'),
    ]);
});

Route::get('/sql-injection', [SeguridadController::class, 'index']);

Route::get('/perfil', function () {
    return view('perfil', [
        'user' => Auth::user(),
    ]);
})->middleware('auth');

Route::get('/home', function () {
    return '
        <h1>Bienvenido</h1>
        <p>Has iniciado sesión correctamente.</p>
        <p>Usuario: '.Auth::user()->name.'</p>
    ';
})->middleware('auth');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// routes/web.php
Route::middleware('throttle:login')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('admin/productos', ProductoWebController::class)
        ->names('admin.productos');
});