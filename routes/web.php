<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\viewsController;

Route::get('/', [viewsController::class, 'home'])->name('home');
