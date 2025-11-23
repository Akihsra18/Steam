<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JeuxController;
use App\Http\Controllers\UsagersController;
use App\Http\Middleware\RoleMiddleware;


Route::get('/', function () {
    return view('welcome');
});


Route::get('steam', function () {
    return view('steam');
});


Route::get('jeux', [JeuxController::class, 'index'])
->name('jeux.index');


Route::get('browse', [JeuxController::class, 'browse'])
->name('jeux.browse');


Route::get('details', [JeuxController::class, 'details'])
->name('jeux.details');


Route::get('streams', [JeuxController::class, 'streams'])
->name('jeux.streams');


Route::get('jeux/{jeu}', [JeuxController::class, 'show'])
->name('jeux.show');


Route::get('create', [JeuxController::class, 'create'])
->name('jeux.create');


Route::post('jeux', [JeuxController::class, 'store'])
->name('jeux.store');


Route::get('/jeux/{jeu}/modifier', [JeuxController::class, 'edit'])
->name('jeux.edit');


Route::patch('/jeux/{jeu}/modifier', [JeuxController::class, 'update'])
->name('jeux.update');


Route::get('/jeux/{jeu}/supprimer', [JeuxController::class, 'delete'])
->name('jeux.delete');


Route::delete('/jeux/{jeu}', [JeuxController::class, 'destroy'])
->name('jeux.destroy');


Route::get('login', [UsagersController::class, 'showLoginForm'])
->name('login');


Route::post('login', [UsagersController::class, 'login']);


Route::post('logout', [UsagersController::class, 'logout'])
->name('logout');


Route::get('register', [UsagersController::class, 'showRegisterForm'])
->name('register');


Route::post('register', [UsagersController::class, 'register']);


Route::post('/jeux/{jeu}/comment', [JeuxController::class, 'storeComments'])
->name('jeux.storeComments');


Route::post('/jeux/{jeu}/download', [JeuxController::class, 'download'])
->name('jeux.download');


Route::get('profile', [UsagersController::class, 'profile'])
->name('jeux.profile');


Route::get('/profile/{usager}/modifier', [UsagersController::class, 'edit'])
->name('usagers.edit');


Route::patch('/profile/{usager}/modifier', [UsagersController::class, 'update'])
->name('usagers.update');


Route::get('/profile/{usager}/supprimer', [UsagersController::class, 'delete'])
->name('usagers.delete');


Route::delete('/profile/{usager}', [UsagersController::class, 'destroy'])
->name('usagers.destroy');


Route::get('usagers', [UsagersController::class, 'index'])
->name('usagers.index');


Route::get('/usagers/create', [UsagersController::class, 'create'])
->name('usagers.create');


Route::get('/profile/createGr', [UsagersController::class, 'createGr'])
->name('usagers.createGr');


Route::post('/profile', [UsagersController::class, 'store'])
->name('usagers.store');

