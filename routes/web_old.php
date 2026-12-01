<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeticioneController;

Route::get('/', [PagesController::class, 'home'])->name('home');

Route::get('/users/firmas', [UserController::class, 'peticionesFirmadas'])
    ->middleware('auth');

Route::controller(PeticioneController::class)->group(function () {

    Route::get('peticiones/index', 'index')->name('peticiones.index');
    Route::get('peticiones/{id}', 'show')->name('peticiones.show');

    Route::middleware('auth')->group(function () {
        Route::get('mispeticiones', 'listMine')->name('peticiones.mine');
        Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas');
        Route::get('peticion/add', 'create')->name('peticiones.create');
        Route::post('peticion', 'store')->name('peticiones.store');
        Route::delete('peticiones/{id}', 'delete')->name('peticiones.delete');
        Route::put('peticiones/{id}', 'update')->name('peticiones.update');
        Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
        Route::get('peticiones/edit/{id}', 'update')->name('peticiones.edit');
    });

});
