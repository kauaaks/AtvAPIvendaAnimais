<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimaisController;

Route::get('/', function () {
    return response()->json([
        'sucess'=> true
    ]);
});


Route::get('/Animais', [AnimaisController::class, 'index']);
Route::get('/Animais/{id}', [AnimaisController::class, 'show']);

Route::post('/Animais', [AnimaisController::class, 'store']);

Route::put('/Animais/{id}', [AnimaisController::class, 'update']);

Route::delete('/Animais/{id}', [AnimaisController::class, 'destroy']);
?>
