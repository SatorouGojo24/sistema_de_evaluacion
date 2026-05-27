<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaestroController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\SimpleLoginController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CulturalEventController;
use App\Http\Controllers\CulturalEventCrudController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [EncuestaController::class, 'adminDashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/login/simple', [SimpleLoginController::class, 'showLoginForm'])->name('login.simple');
Route::post('/login/simple', [SimpleLoginController::class, 'loginByName']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('/ratings', [RatingController::class, 'store'])->name('ratings.store');
    
    // Rutas para mostrar y guardar el formulario de encuestas
    Route::get('/encuestas', [EncuestaController::class, 'create'])->name('encuestas.create');
    Route::post('/encuestas', [EncuestaController::class, 'store'])->name('encuestas.store');
    
    Route::resource('maestros', MaestroController::class);
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::get('eventos/{type}', [CulturalEventController::class, 'show'])->name('eventos.show');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/encuestas/graficas', [EncuestaController::class, 'graficas'])->name('encuestas.graficas');
    Route::get('/maestros/{maestro}/resultados', [EncuestaController::class, 'resultados'])->name('maestros.resultados');
    Route::get('/encuestas/{encuesta}/pdf', [EncuestaController::class, 'generarPdf'])->name('encuestas.pdf');
    Route::get('/encuestas/resumen', [EncuestaController::class, 'resumen'])->name('encuestas.resumen');
    
    Route::resource('cultural-events-crud', CulturalEventCrudController::class)->parameters([
        'cultural-events-crud' => 'event'
    ]);
});

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');