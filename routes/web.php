<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



use App\Http\Controllers\AdminAuthController;
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/rendezvous', [AdminController::class, 'index'])->name('admin.rendezvous');Route::post('/admin/rendezvous/{id}/statut', [AdminController::class, 'changerStatut'])->name('admin.rendezvous.statut');
use App\Http\Controllers\RendezvousController;

Route::get('/rendezvous/disponibles', [RendezvousController::class, 'disponibles'])->name('rendezvous.disponibles');
Route::post('/rendezvous/reserver', [RendezvousController::class, 'reserver'])->name('rendezvous.reserver');
use Illuminate\Support\Facades\Auth;

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); // ou la page de ton choix
})->name('logout');
require __DIR__.'/auth.php';


Route::get('/admin/rendezvous/{id}/edit', [RendezvousController::class, 'edit'])->name('admin.rendezvous.edit');
Route::post('/admin/rendezvous/{id}/update', [RendezvousController::class, 'update'])->name('admin.rendezvous.update');
Route::post('/admin/rendezvous/{id}/delete', [RendezvousController::class, 'destroy'])->name('admin.rendezvous.delete');
Route::get('/admin/rendezvous/create', [App\Http\Controllers\RendezvousController::class, 'create'])->name('admin.rendezvous.create');
Route::post('/admin/rendezvous/store', [App\Http\Controllers\RendezvousController::class, 'store'])->name('admin.rendezvous.store');
Route::get('/admin/rendezvous/create', [App\Http\Controllers\RendezvousController::class, 'create'])->name('admin.rendezvous.create');

Route::get('/admin/creneaux/create', [App\Http\Controllers\CreneauController::class, 'create'])->name('admin.creneaux.create');
Route::post('/admin/creneaux/store', [App\Http\Controllers\CreneauController::class, 'store'])->name('admin.creneaux.store');