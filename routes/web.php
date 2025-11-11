<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/helloworld', function () {
    return response()->json(['message' => 'Hello, World!']);
});

Route::get('/tasks', [TaskController::class, 'index']);

