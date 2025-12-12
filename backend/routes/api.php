<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('contactos', \App\Http\Controllers\ContactoController::class);
