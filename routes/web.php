<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfesseurController;


Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth');

Route::prefix('admin/professeurs')->name('admin.professeurs.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexProfesseurs'])->name('index');
    Route::get('/create', [AdminController::class, 'createProfesseur'])->name('create');
    Route::post('/', [AdminController::class, 'storeProfesseur'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showProfesseur'])->name('show');
    Route::put('/{id}', [AdminController::class, 'updateProfesseur'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroyProfesseur'])->name('destroy');
});

Route::prefix('admin/filieres')->name('admin.filieres.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexFilieres'])->name('index');
    Route::get('/create', [AdminController::class, 'createFiliere'])->name('create');
    Route::post('/', [AdminController::class, 'storeFiliere'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showFiliere'])->name('show');
    Route::put('/{id}', [AdminController::class, 'updateFiliere'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroyFiliere'])->name('destroy');
});


Route::prefix('admin/groupes')->name('admin.groupes.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexGroupes'])->name('index');
    Route::get('/create', [AdminController::class, 'createGroupe'])->name('create');
    Route::post('/', [AdminController::class, 'storeGroupe'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showGroupe'])->name('show');
    Route::put('/{id}', [AdminController::class, 'updateGroupe'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroyGroupe'])->name('destroy');
});


Route::prefix('admin/matieres')->name('admin.matieres.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexMatieres'])->name('index');
    Route::get('/create', [AdminController::class, 'createMatiere'])->name('create');
    Route::post('/', [AdminController::class, 'storeMatiere'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showMatiere'])->name('show');
    Route::put('/{id}', [AdminController::class, 'updateMatiere'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroyMatiere'])->name('destroy');
});


Route::prefix('admin/modules')->name('admin.modules.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexModules'])->name('index');
    Route::get('/create', [AdminController::class, 'createModule'])->name('create');
    Route::post('/', [AdminController::class, 'storeModule'])->name('store');
    Route::get('/{id}', [AdminController::class, 'showModule'])->name('show');
    Route::put('/{id}', [AdminController::class, 'updateModule'])->name('update');
    Route::delete('/{id}', [AdminController::class, 'destroyModule'])->name('destroy');
});


Route::prefix('admin/assignations')->name('admin.assignations.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexAssignations'])->name('index');
    Route::get('/{professeurId}/create', [AdminController::class, 'createAssignation'])->name('create');
    Route::post('/{professeurId}', [AdminController::class, 'storeAssignation'])->name('store');
});

Route::prefix('admin/cahiers')->name('admin.cahiers.')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'indexCahiersTexte'])->name('index');
    Route::get('/{id}', [AdminController::class, 'showCahierTexte'])->name('show');
});


Route::prefix('professeur')->name('professeur.')->middleware('auth:professeur')->group(function () {
    Route::get('/dashboard', [ProfesseurController::class, 'dashboard'])->name('dashboard');
    
    Route::prefix('cahier')->name('cahier.')->group(function () {
        Route::get('/create', [ProfesseurController::class, 'createCahierTexte'])->name('create');
        Route::post('/', [ProfesseurController::class, 'storeCahierTexte'])->name('store');
        Route::get('/{id}', [ProfesseurController::class, 'showCahierTexte'])->name('show');
        Route::get('/{id}/edit', [ProfesseurController::class, 'editCahierTexte'])->name('edit');
        Route::put('/{id}', [ProfesseurController::class, 'updateCahierTexte'])->name('update');
        Route::delete('/{id}', [ProfesseurController::class, 'destroyCahierTexte'])->name('destroy');
    });
});



