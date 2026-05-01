<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SymptomController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DiagnosisController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\InterventionPackageController;

Route::get('/articles', [ArticleController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/admin/stats', [AdminController::class, 'stats']);
Route::get('/admin/diagnosis-trend', [AdminController::class, 'diagnosisTrend']);

// routes/api.php
Route::get('/admin/user-history', [AdminController::class, 'userHistory']);
Route::get('/admin/user-diagnoses/{user_id}', [AdminController::class, 'userDiagnoses']);

Route::apiResource('articles', ArticleController::class);
Route::apiResource('symptoms', SymptomController::class);
Route::apiResource('recommendations', RecommendationController::class);
// Fallback for clients that send multipart/form-data updates.
// PHP does not reliably parse multipart bodies for PUT/PATCH, so accept POST here.
Route::post('/recommendations/{id}', [RecommendationController::class, 'update']);

Route::post('/intervention-packages', [InterventionPackageController::class, 'fromCfResults']);
Route::apiResource('diagnoses', DiagnosisController::class);
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::patch('/users/{id}', [UserController::class, 'update']);
Route::put('/users/{id}/password', [UserController::class, 'updatePassword']);
Route::patch('/users/{id}/password', [UserController::class, 'updatePassword']);
Route::patch('/users/{id}/role', [UserController::class, 'updateRole']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);