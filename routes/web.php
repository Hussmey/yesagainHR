<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HeureSupplementaireController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\CongeController;

use App\Http\Controllers\MacCheckoutController;
use App\Http\Controllers\MacRepairController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DocumentController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/mac-checkouts', [MacCheckoutController::class, 'index'])->name('mac-checkouts.index');
Route::get('/mac-checkouts/create', [MacCheckoutController::class, 'create'])->name('mac-checkouts.create');
Route::post('/mac-checkouts', [MacCheckoutController::class, 'store'])->name('mac-checkouts.store');


Route::group(['middleware' => ['auth']], function() {
    Route::resource('permissions', PermissionController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);

    Route::get('/heures/events', [HeureSupplementaireController::class, 'events'])->name('heures.events');
    Route::get('/heures/calendar', [HeureSupplementaireController::class, 'calendar'])
    ->name('heures.calendar');
    Route::resource('heures', HeureSupplementaireController::class);

    Route::get('/absences/create/employee', [AbsenceController::class, 'createAsEmployee'])->name('absences.create.employee');
    Route::post('/absences/store/employee', [AbsenceController::class, 'storeAsEmployee'])->name('absences.store.employee');

    Route::get('/absences/create/admin', [AbsenceController::class, 'createAsAdmin'])->name('absences.create.admin');
    Route::post('/absences/store/admin', [AbsenceController::class, 'storeAsAdmin'])->name('absences.store.admin');

    Route::resource('absences', AbsenceController::class)->except(['create', 'store']);

    Route::resource('conges', CongeController::class)->except(['create', 'store']);

    Route::get('/conges/create/employee', [CongeController::class, 'createAsEmployee'])->name('conges.create.employee');
    Route::post('/conges/store/employee', [CongeController::class, 'storeAsEmployee'])->name('conges.store.employee');

    Route::get('/conges/create/admin', [CongeController::class, 'createAsAdmin'])->name('conges.create.admin');
    Route::post('/conges/store/admin', [CongeController::class, 'storeAsAdmin'])->name('conges.store.admin');

    Route::get('/mac-repairs/create', [MacRepairController::class, 'create'])->name('mac-repairs.create');
    Route::post('/mac-repairs', [MacRepairController::class, 'store'])->name('mac-repairs.store');
    Route::get('/mac-repairs', [MacRepairController::class, 'index'])->name('mac-repairs.index');


    Route::put('/users/{user}/password', [\App\Http\Controllers\UserController::class, 'updatePassword'])
        ->name('users.password.update')
        ->middleware('can:edit user');
    Route::post('/settings/overtime/toggle', [SettingsController::class, 'toggleOvertime'])
        ->name('settings.overtime.toggle');

    Route::resource('documents', DocumentController::class);
    Route::post('/users/{user}/documents', [DocumentController::class, 'storeForUser'])
        ->name('users.documents.store');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard.index');

});

