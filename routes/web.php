<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

// Page d'accueil
Route::get('/', function () {
    return redirect()->route('login');
});

// Redirection dynamique après login
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'candidat') {
        return redirect()->route('candidat.dashboard');
    }

    abort(403);
})->middleware(['auth'])->name('dashboard');

// Routes profil (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 👉 Routes pour admin et candidat
use App\Http\Controllers\OffreController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CandidatController;
use App\Http\Controllers\ResponsableController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\CommuneController;
use App\Http\Controllers\QuartierController;
use App\Http\Controllers\TypeResponsableController;

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('offres', OffreController::class);
    Route::get('/admin/projets', [ProjetController::class, 'adminIndex'])->name('admin.projets.index');
    Route::get('/admin/projets/{projet}', [ProjetController::class, 'adminShow'])->name('admin.projets.show');
    Route::patch('/admin/projets/{projet}/valider', [ProjetController::class, 'valider'])->name('admin.projets.valider');
    Route::patch('/admin/projets/{projet}/rejeter', [ProjetController::class, 'rejeter'])->name('admin.projets.rejeter');
    Route::resource('responsables', ResponsableController::class);
    Route::get('/admin/parametrage', function () {
    return view('admin.parametrage');
})->name('admin.parametrage');
 Route::resource('regions', RegionController::class)->except(['show']);
    Route::resource('departements', DepartementController::class)->except(['show']);
    Route::resource('communes', CommuneController::class)->except(['show']);
    Route::resource('quartiers', QuartierController::class)->except(['show']);
    Route::resource('type-responsables', TypeResponsableController::class)->except(['show']);
});

// CANDIDAT
Route::middleware(['auth', 'role:candidat'])->group(function () {
    Route::get('/candidat/dashboard', [CandidatController::class, 'index'])->name('candidat.dashboard');
    Route::resource('projets', ProjetController::class);
});
//->except(['destroy'])

require __DIR__.'/auth.php';
