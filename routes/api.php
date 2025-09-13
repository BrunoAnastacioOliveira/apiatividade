<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstoqueController;

// Define rotas API RESTful para o controller EstoqueController
Route::apiResource('estoque', EstoqueController::class);
