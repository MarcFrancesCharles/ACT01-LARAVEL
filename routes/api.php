<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Task;

Route::get('/users', function (Request $request) {
    return $request->user();

})->middleware('auth:sanctum');

Route::get('/users', function () {
    return User::all();
});

Route::get('/tasks', function () {
    return Task::all();
});

//ROUTE GET TASK PER USER ID

Route::get('/users/{id}/tasks', function ($id) {
    return Task::where('user_id', $id)->get();
});
