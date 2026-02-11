<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\VirementController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\XmlController;
use App\Http\Controllers\ImportJsonController;

/*
|--------------------------------------------------------------------------
| Accueil
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/admin');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentification ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AdminAuthController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Routes protégées ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ressources
    Route::resource('clients', ClientController::class);
    Route::resource('comptes', CompteController::class);
    Route::resource('virements', VirementController::class);

    // Relations
    Route::get('/clients/{client}/comptes', [ClientController::class, 'comptes'])->name('clients.comptes');
    Route::get('/comptes/client/{client}', [CompteController::class, 'parClient'])->name('comptes.par-client');

    // Virements
    Route::post('/virements/verifier', [VirementController::class, 'verifierVirement'])->name('virements.verifier');
    Route::post('/virements/effectuer', [VirementController::class, 'effectuerVirement'])->name('virements.effectuer');
    
    Route::post('/json/import', [JsonController::class, 'import'])->name('json.import');
    Route::post('/json/validate', [JsonController::class, 'validateJson'])->name('json.validate');
    Route::get('/json/show', [JsonController::class, 'showJson'])->name('json.show');
    /*
    |--------------------------------------------------------------------------
    | XML / XSD (IMPORT / EXPORT / VALIDATION)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        Route::get('/xml', [XmlController::class, 'index'])->name('xml.index');
        Route::post('/xml/import', [XmlController::class, 'import'])->name('xml.import');
        Route::post('/xml/validate', [XmlController::class, 'validateXml'])->name('xml.validate');
        Route::get('/xml/show', [XmlController::class, 'showXml'])->name('xml.show');
        Route::get('/xml/imports', [XmlController::class, 'showImports'])->name('xml.imports');
        Route::delete('/xml/imports/{id}', [XmlController::class, 'deleteImport'])->name('xml.delete');
        Route::post('/xml/clear-history', [XmlController::class, 'clearHistory'])->name('xml.clear-history');
        

    });

    

});

/*
|--------------------------------------------------------------------------
| Routes utilisateurs (Fortify / Livewire)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::view('user-dashboard', 'dashboard')
        ->middleware(['verified'])
        ->name('user.dashboard');

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            )
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
