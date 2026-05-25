<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MedicalCaseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AdminController;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// --- ROUTE SECURISEE TABLEAU DE BORD STANDARD ---
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- ROUTES RESERVEES EXCLUSIVEMENT A L'ADMINISTRATEUR (CDSS) ---
// Utilisation unique et propre de l'alias 'admin' enregistré dans bootstrap/app.php
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.index');
});

// --- ROUTES POUR L'ASSISTANT VIRTUEL IA ---
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/assistant-virtuel', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/assistant-virtuel/envoyer', [ChatbotController::class, 'envoyer'])->name('chatbot.envoyer');
});

// --- ROUTES POUR LA RECEPTION ET ADMISSION ---
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/reception/nouvelle', [ReceptionController::class, 'create'])->name('reception.create');
    Route::post('/reception/enregistrer', [ReceptionController::class, 'store'])->name('reception.store');
});

// --- ROUTES POUR TOUS LES MEDECINS CONNECTES ---
Route::middleware('auth')->group(function () {
    // Gestion du profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Suivi et recherche des cas cliniques
    Route::get('/recherche-traitement', [MedicalCaseController::class, 'rechercher'])->name('recherche.traitement');
    Route::get('/cas/nouveau', [MedicalCaseController::class, 'create'])->name('medical-cases.create');
    Route::post('/cas/enregistrer', [MedicalCaseController::class, 'store'])->name('medical-cases.store');
});

require __DIR__.'/auth.php';