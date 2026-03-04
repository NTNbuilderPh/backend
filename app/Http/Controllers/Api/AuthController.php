<?php

namespace App\Http\Controllers\Api\AuthController;

Route::post('/login' , [AuthController::class, 'login']);

Route::get('/token-test' , function(){
    $user = \App\Models\User::first();
    return $user->createToken('test')->plainTextToken;
})

Route::post('/login' , [AuthController::class , 'login']);
