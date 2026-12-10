<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\Admin\LivreController as AdminLivreController;
use App\Http\Controllers\Admin\AuteurController as AdminAuteurController;
use App\Http\Controllers\Admin\EditeurController as AdminEditeurController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\GestionCategorieController;
use App\Http\Controllers\GestionLivreController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes web de BiblioTech
|--------------------------------------------------------------------------
| Chaque ligne associe une URL (et un verbe HTTP) à une action.
| ->name('…') donne un nom à la route : dans les vues on écrit
| route('livres.index') plutôt que '/livres' — si l'URL change, rien ne casse.
*/

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Page statique : pas besoin de contrôleur
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/livre/{id}', [LivreController::class, 'show'])->whereNumber('id')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');

// Parcours par catégorie
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategorieController::class, 'show'])->name('categories.show');

// Démonstration : paramètre optionnel dans l'URL (séance 1)
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'createLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'storeLogin'])->middleware('throttle:10,1');
    Route::get('/inscription', [AuthController::class, 'createRegistration'])->name('register');
    Route::post('/inscription', [AuthController::class, 'storeRegistration']);
});

Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'emprunter'])->name('livres.emprunter');
    Route::get('/emprunts', [EmpruntController::class, 'mes'])->name('emprunts.mes');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('livres', AdminLivreController::class)->except(['show']);
        Route::resource('auteurs', AdminAuteurController::class)->except(['show']);
        Route::resource('editeurs', AdminEditeurController::class)->except(['show']);
    });
});

Route::prefix('gestion')
    ->name('gestion.')
    ->middleware(['auth', 'role:admin,bibliothecaire'])
    ->group(function () {
        Route::resource('livres', GestionLivreController::class);
        Route::resource('categories', GestionCategorieController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['categories' => 'categorie']);
        Route::get('/emprunts/retards', [EmpruntController::class, 'retards'])->name('emprunts.retards');
        Route::post('/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');
    });
