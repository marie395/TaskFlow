<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeController;

// ── Page d'accueil ───────────────────────────────────────────────
Route::get('/', fn() => view('welcome'))->name('home');

// ── Authentification (pas de middleware guest) ───────────────────
Route::get('/inscription',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AuthController::class, 'register']);
Route::get('/connexion',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/connexion',   [AuthController::class, 'login']);
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

// ════════════════════════════════════════════════════════════════
//  ESPACE ADMINISTRATEUR  (guard : admin)
// ════════════════════════════════════════════════════════════════
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard',                  [AdminController::class, 'dashboard'])->name('dashboard');

    // Projets
    Route::get('/projets',                    [AdminController::class, 'projets'])->name('projets');
    Route::get('/projets/nouveau',            [AdminController::class, 'creerProjet'])->name('projets.create');
    Route::post('/projets',                   [AdminController::class, 'sauvegarderProjet'])->name('projets.store');
    Route::get('/projets/{projet}/modifier',  [AdminController::class, 'editerProjet'])->name('projets.edit');
    Route::put('/projets/{projet}',           [AdminController::class, 'mettreAJourProjet'])->name('projets.update');
    Route::delete('/projets/{projet}',        [AdminController::class, 'supprimerProjet'])->name('projets.delete');

    // Tâches
    Route::get('/taches',                     [AdminController::class, 'taches'])->name('taches');
     Route::get('/taches/nouvelle',           [AdminController::class, 'createTache'])->name('tache.create'); // ✅ c'est ici
    Route::post('/taches',                    [AdminController::class, 'sauvegarderTache'])->name('taches.store');
    Route::get('/taches/{tache}',             [AdminController::class, 'afficherTache'])->name('taches.show');
    Route::get('/taches/{tache}/modifier',    [AdminController::class, 'editerTache'])->name('taches.edit');
    Route::put('/taches/{tache}',             [AdminController::class, 'mettreAJourTache'])->name('taches.update');
    Route::delete('/taches/{tache}',          [AdminController::class, 'supprimerTache'])->name('taches.delete');

    // Notifications

Route::get('/admin/notifications', [AdminController::class, 'Appnotifications'])->name('Appnotifications');
Route::post('/admin/notifications', [AdminController::class, 'envoyerAppnotification'])->name('Appnotifications.send');

    // Employés
    Route::get('/employes',                   [AdminController::class, 'employes'])->name('employes');
});

// ════════════════════════════════════════════════════════════════
//  ESPACE EMPLOYÉ  (guard : employe)
// ════════════════════════════════════════════════════════════════
Route::middleware(['auth:employe'])->prefix('espace')->name('employe.')->group(function () {

    Route::get('/dashboard',                           [EmployeController::class, 'dashboard'])->name('dashboard');

    // Tâches
    Route::get('/mes-taches',                          [EmployeController::class, 'taches'])->name('taches');
    Route::get('/mes-taches/{tache}',                  [EmployeController::class, 'afficherTache'])->name('taches.show');
    Route::put('/mes-taches/{tache}/statut',           [EmployeController::class, 'mettreAJourStatut'])->name('taches.statut');
    Route::post('/mes-taches/{tache}/commentaire',     [EmployeController::class, 'ajouterCommentaire'])->name('taches.commentaire');

    // Notifications
    Route::get('/notifications',                       [EmployeController::class, 'notifications'])->name('notifications');
    Route::put('/notifications/{notification}/lu',     [EmployeController::class, 'marquerCommeLu'])->name('notifications.lu');
    Route::patch('/notifications/tout-lire',              [EmployeController::class, 'toutMarquerCommeLu'])->name('notifications.readAll');
    Route::patch('/notifications/{notification}/lire',    [EmployeController::class, 'marquerCommeLu'])->name('notifications.read');
});
