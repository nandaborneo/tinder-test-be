<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PeopleController;

Route::get('/people', [PeopleController::class, 'index']);
Route::post('/people/{id}/like', [PeopleController::class, 'like'])->middleware('throttle:60,1');
Route::post('/people/{id}/dislike', [PeopleController::class, 'dislike'])->middleware('throttle:60,1');
Route::get('/people/liked', [PeopleController::class, 'liked']);