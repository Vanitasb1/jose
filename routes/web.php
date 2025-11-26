<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParqueoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Rutas públicas
Route::get('/', function () {
    return view('form');
})->name('home');

// Rutas de autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware('auth')->group(function () {
    // Dashboard de parqueos
    Route::get('/dashboard', [ParqueoController::class, 'dashboard'])->name('dashboard');
    Route::get('/parqueos/dashboard', [ParqueoController::class, 'dashboard'])->name('parqueos.dashboard');
    
    // CRUD de parqueos
    Route::get('/parqueos/create', [ParqueoController::class, 'create'])->name('parqueos.create');
    Route::post('/parqueos', [ParqueoController::class, 'store'])->name('parqueos.store');
    Route::get('/parqueos/{parqueo}/edit', [ParqueoController::class, 'edit'])->name('parqueos.edit');
    Route::put('/parqueos/{parqueo}', [ParqueoController::class, 'update'])->name('parqueos.update');
    Route::post('/parqueos/{parqueo}/salida', [ParqueoController::class, 'registrarSalida'])->name('parqueos.salida');
    
    // API para AJAX
    Route::get('/api/parqueos', [ParqueoController::class, 'listar'])->name('parqueos.listar');
    
    // Rutas solo para administrador
    Route::middleware('admin')->group(function () {
        Route::delete('/parqueos/{parqueo}', [ParqueoController::class, 'destroy'])->name('parqueos.destroy');
    });
});

Route::get('/saludo/{nombre}', function ($nombre) {
    return "Hola, " . htmlspecialchars($nombre) . "!";
});

Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios');

// Create usuario
Route::get('/usuarios/create', [UsuariosController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UsuariosController::class, 'store'])->name('usuarios.store');

// Form routes
Route::get('/form', function () {
    return view('form');
})->name('form');

Route::post('/form', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'nullable|string',
    ]);

    return redirect()->route('form')->with('success', 'Datos recibidos correctamente')->with('data', $data);
})->name('form.submit');