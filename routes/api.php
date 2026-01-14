<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MealPlanController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('recipes', RecipeController::class);

// Публичные маршруты (без аутентификации)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/users', [AuthController::class, 'getUsers']);
Route::apiResource('recipes', RecipeController::class);
    Route::apiResource('meal-plans', MealPlanController::class);
    Route::get('/meal-plans/user/{userId}', [MealPlanController::class, 'byUser']);
    Route::get('/meal-plans/date/{date}', [MealPlanController::class, 'byDate']);
    Route::get('/meal-plans/weekly/{userId}/{startDate}', [MealPlanController::class, 'weekly']);
// Защищенные маршруты (требуют аутентификации)
Route::middleware('auth:sanctum')->group(function () {
    
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    
    
    // Защищенные маршруты для рецептов и планов меню
    

});

// Публичные GET маршруты (если нужны)
Route::get('/recipes', [RecipeController::class, 'index']);
Route::get('/recipes/{id}', [RecipeController::class, 'show']);