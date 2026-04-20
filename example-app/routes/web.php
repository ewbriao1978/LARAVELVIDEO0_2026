<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FuncionariosController;

// todo href no html age como get
Route::get('form_inserir', [FuncionariosController::class, 'showFormInserir']);
Route::get('/', [FuncionariosController::class, 'index']);
Route::post('inserir', [FuncionariosController::class, 'inserirFuncionario']);
Route::delete('remove', [FuncionariosController::class, 'destroy']);
Route::get('formedit/{id}', [FuncionariosController::class, 'showEditform']);
Route::put('update', [FuncionariosController::class, 'update']);

