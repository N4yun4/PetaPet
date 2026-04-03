<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VaccinationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pets
    Route::resource('pets', PetController::class);

    // Health Records (nested under pet)
    Route::get('/pets/{petId}/health-records', [HealthRecordController::class, 'index'])->name('health-records.index');
    Route::get('/pets/{petId}/health-records/create', [HealthRecordController::class, 'create'])->name('health-records.create');
    Route::post('/pets/{petId}/health-records', [HealthRecordController::class, 'store'])->name('health-records.store');
    Route::get('/pets/{petId}/health-records/{id}/edit', [HealthRecordController::class, 'edit'])->name('health-records.edit');
    Route::put('/pets/{petId}/health-records/{id}', [HealthRecordController::class, 'update'])->name('health-records.update');
    Route::delete('/pets/{petId}/health-records/{id}', [HealthRecordController::class, 'destroy'])->name('health-records.destroy');

    // Vaccinations (nested under pet)
    Route::get('/pets/{petId}/vaccinations', [VaccinationController::class, 'index'])->name('vaccinations.index');
    Route::get('/pets/{petId}/vaccinations/create', [VaccinationController::class, 'create'])->name('vaccinations.create');
    Route::post('/pets/{petId}/vaccinations', [VaccinationController::class, 'store'])->name('vaccinations.store');
    Route::get('/pets/{petId}/vaccinations/{id}/edit', [VaccinationController::class, 'edit'])->name('vaccinations.edit');
    Route::put('/pets/{petId}/vaccinations/{id}', [VaccinationController::class, 'update'])->name('vaccinations.update');
    Route::delete('/pets/{petId}/vaccinations/{id}', [VaccinationController::class, 'destroy'])->name('vaccinations.destroy');

    // Admin only
    Route::middleware('role:admin')->resource('users', UserController::class);

    // About
    Route::get('/about', function () {
        return view('about');
    })->name('about');
});
