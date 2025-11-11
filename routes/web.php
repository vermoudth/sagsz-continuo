<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\HomePanelController;
use App\Http\Controllers\FormAnimalController;
use App\Http\Controllers\CrianzaController;
use App\Http\Controllers\API\MonitoreoAmbientalController;
use App\Http\Controllers\TrasladosController;
use App\Http\Controllers\NutricionController;
use App\Http\Controllers\LaboratorioController;


/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/
Route::get('/', [IndexController::class, 'index'])->name('index');
Route::post('/login', [IndexController::class, 'login'])->name('login');
Route::post('/logout', [IndexController::class, 'logout'])->name('logout');

Route::get('/register', [RegistrationController::class, 'show'])->name('auth.register');
Route::post('/register', [RegistrationController::class, 'register'])->name('auth.register');

/*
|--------------------------------------------------------------------------
| Panel Principal
|--------------------------------------------------------------------------
*/
Route::get('/homePanel', [HomePanelController::class, 'index'])->name('homePanel');

/*
|--------------------------------------------------------------------------
| Módulo de Crianza
|--------------------------------------------------------------------------
*/
/*Route::prefix('crianza')->group(function () {
    Route::get('/', [CrianzaController::class, 'index'])->name('crianza.index');
    Route::post('/', [CrianzaController::class, 'store'])->name('crianza.store');
    Route::put('/{id}', [CrianzaController::class, 'update'])->name('crianza.update');
    Route::delete('/{id}', [CrianzaController::class, 'destroy'])->name('crianza.destroy');
});*/
Route::middleware('auth')->prefix('crianza')->name('crianza.')->group(function () {
    
    Route::get('/', [App\Http\Controllers\CrianzaController::class, 'index'])
         ->middleware('permission:crianza.ver')
         ->name('index');

    Route::get('/crear', [App\Http\Controllers\CrianzaController::class, 'create'])
         ->middleware('permission:crianza.crear')
         ->name('create');
    
    Route::post('/', [App\Http\Controllers\CrianzaController::class, 'store'])
         ->middleware('permission:crianza.crear') 
         ->name('store');

    Route::get('/{id}/editar', [App\Http\Controllers\CrianzaController::class, 'edit'])
         ->middleware('permission:crianza.editar')
         ->name('edit');

    Route::put('/{id}', [App\Http\Controllers\CrianzaController::class, 'update'])
         ->middleware('permission:crianza.editar') 
         ->name('update');

    Route::delete('/{id}', [App\Http\Controllers\CrianzaController::class, 'destroy'])
         ->middleware('permission:crianza.eliminar')
         ->name('destroy');
});

/*
|--------------------------------------------------------------------------
| Módulo de Laboratorio
|--------------------------------------------------------------------------
*/
/*Route::prefix('laboratorio')->group(function () {
    Route::get('/', [LaboratorioController::class, 'index'])->name('laboratorio.index');
    Route::post('/', [LaboratorioController::class, 'store'])->name('laboratorio.store');
    Route::put('/{id}', [LaboratorioController::class, 'update'])->name('laboratorio.update');
    Route::delete('/{id}', [LaboratorioController::class, 'destroy'])->name('laboratorio.destroy');
});*/
Route::middleware('auth')->prefix('laboratorio')->name('laboratorio.')->group(function () {
    
    // GET /laboratorio (Muestra la lista)
    Route::get('/', [LaboratorioController::class, 'index'])
         ->middleware('permission:laboratorio.ver')
         ->name('index');

    // GET /laboratorio/crear (Muestra el formulario para crear)
    Route::get('/crear', [LaboratorioController::class, 'create'])
         ->middleware('permission:laboratorio.crear')
         ->name('create');
    
    // POST /laboratorio (Guarda el nuevo registro)
    Route::post('/', [LaboratorioController::class, 'store'])
         ->middleware('permission:laboratorio.crear') // Usa el mismo permiso que 'create'
         ->name('store');

    // GET /laboratorio/{id}/editar (Muestra el formulario para editar)
    // NOTA: {id} debe ir DESPUÉS de /crear, o Laravel pensará que "crear" es un ID.
    Route::get('/{id}/editar', [LaboratorioController::class, 'edit'])
         ->middleware('permission:laboratorio.editar')
         ->name('edit');

    // PUT /laboratorio/{id} (Actualiza el registro)
    Route::put('/{id}', [LaboratorioController::class, 'update'])
         ->middleware('permission:laboratorio.editar') // Usa el mismo permiso que 'edit'
         ->name('update');

    // DELETE /laboratorio/{id} (Elimina el registro)
    Route::delete('/{id}', [LaboratorioController::class, 'destroy'])
         ->middleware('permission:laboratorio.eliminar') // Necesitarás crear este permiso
         ->name('destroy');
});

/*
|--------------------------------------------------------------------------
| Módulo de Animales
|--------------------------------------------------------------------------
*/
Route::get('/animal', [FormAnimalController::class, 'create'])->name('animal.create');
Route::post('/animal', [FormAnimalController::class, 'store'])->name('animal.store');
Route::get('/animales', [FormAnimalController::class, 'index'])->name('panel.animales');
Route::get('/animales/data', [FormAnimalController::class, 'getAnimalesData'])->name('animales.data');
Route::delete('/animales/{id}', [FormAnimalController::class, 'destroy'])->name('animal.destroy');

/*
|--------------------------------------------------------------------------
| Módulo de Nutrición
|--------------------------------------------------------------------------
*/
/*Route::prefix('nutricion')->group(function () {
    Route::get('/', [NutricionController::class, 'index'])->name('nutricion.index');
    Route::post('/', [NutricionController::class, 'store'])->name('nutricion.store');
    Route::put('/{id}', [NutricionController::class, 'update'])->name('nutricion.update');
    Route::delete('/{id}', [NutricionController::class, 'destroy'])->name('nutricion.destroy');
});*/
Route::middleware('auth')->prefix('nutricion')->name('nutricion.')->group(function () {
    
    Route::get('/', [App\Http\Controllers\NutricionController::class, 'index'])
         ->middleware('permission:nutricion.ver')
         ->name('index');

    Route::get('/crear', [App\Http\Controllers\NutricionController::class, 'create'])
         ->middleware('permission:nutricion.crear')
         ->name('create');
    
    Route::post('/', [App\Http\Controllers\NutricionController::class, 'store'])
         ->middleware('permission:nutricion.crear') 
         ->name('store');

    Route::get('/{id}/editar', [App\Http\Controllers\NutricionController::class, 'edit'])
         ->middleware('permission:nutricion.editar')
         ->name('edit');

    Route::put('/{id}', [App\Http\Controllers\NutricionController::class, 'update'])
         ->middleware('permission:nutricion.editar') 
         ->name('update');

    Route::delete('/{id}', [App\Http\Controllers\NutricionController::class, 'destroy'])
         ->middleware('permission:nutricion.eliminar')
         ->name('destroy');
});


/*
|--------------------------------------------------------------------------
| Panel de Traslados
|--------------------------------------------------------------------------
*/
//Route::get('/traslados', [TrasladosController::class, 'index'])->name('traslados.index');

/*Route::prefix('traslados')->group(function () {
    Route::get('/', [TrasladosController::class, 'index'])->name('traslados.index');
    Route::post('/', [TrasladosController::class, 'store'])->name('traslados.store');
    //Route::put('/{id}', [TrasladosController::class, 'update'])->name('traslados.update');
    //Route::delete('/{id}', [TrasladosController::class, 'destroy'])->name('traslados.destroy');
});*/
Route::middleware('auth')->prefix('traslados')->name('traslados.')->group(function () {
    
    Route::get('/', [App\Http\Controllers\TrasladosController::class, 'index'])
         ->middleware('permission:traslados.ver')
         ->name('index');

    Route::get('/crear', [App\Http\Controllers\TrasladosController::class, 'create'])
         ->middleware('permission:traslados.crear')
         ->name('create');
    
    Route::post('/', [App\Http\Controllers\TrasladosController::class, 'store'])
         ->middleware('permission:traslados.crear') 
         ->name('store');

    Route::get('/{id}/editar', [App\Http\Controllers\TrasladosController::class, 'edit'])
         ->middleware('permission:traslados.editar')
         ->name('edit');

    /*Route::put('/{id}', [App\Http\Controllers\TrasladosController::class, 'update'])
         ->middleware('permission:traslados.editar') 
         ->name('update');

    Route::delete('/{id}', [App\Http\Controllers\TrasladosController::class, 'destroy'])
         ->middleware('permission:traslados.eliminar')
         ->name('destroy');*/
});

/*
|--------------------------------------------------------------------------
| Módulo de Monitorización Ambiental
|--------------------------------------------------------------------------
*/
Route::get('/monitoreo-ambiental', [MonitoreoAmbientalController::class, 'index']);


/*
|--------------------------------------------------------------------------
| Test y fallback
|--------------------------------------------------------------------------
*/
Route::get('/test-503', function () {
    abort(503);
});

// Fallback SPA: redirige cualquier otra ruta a homePanel
Route::get('/{any}', function () {
    return redirect('/homePanel');
})->where('any', '.*');
