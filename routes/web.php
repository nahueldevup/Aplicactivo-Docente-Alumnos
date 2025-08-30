<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\MaestroController;

// Autenticación
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthController::class, 'logout']);

// Registro
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Dashboards (protegidos por autenticación)
Route::middleware(['auth'])->group(function () {
    // Alumno
    Route::prefix('alumno')->group(function () {
        Route::get('/dashboard', [AlumnoController::class, 'dashboard'])->name('alumno.dashboard');
        Route::post('/update', [AlumnoController::class, 'update'])->name('alumno.update');
    });
    
    // Maestro
    Route::prefix('maestro')->group(function () {
        Route::get('/dashboard', [MaestroController::class, 'dashboard'])->name('maestro.dashboard');
        Route::post('/update', [MaestroController::class, 'update'])->name('maestro.update');
        Route::get('/buscar', [MaestroController::class, 'buscarAlumnos'])->name('maestro.buscar');
    });
});