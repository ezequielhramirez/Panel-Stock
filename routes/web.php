<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return redirect('/productos');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rutas para productos (requiere autenticación)
Route::middleware(['auth'])->group(function () {
    Route::get('productos', function () {
        return view('productos.panel');
    })->name('productos.index');
    
    Route::resource('productos', ProductoController::class)->except(['index']);
    Route::patch('productos/{producto}/stock', [ProductoController::class, 'actualizarStock'])
        ->name('productos.actualizar-stock');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
