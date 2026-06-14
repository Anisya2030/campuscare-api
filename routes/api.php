<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProgressController;
use Illuminate\Support\Facades\Route;

Route::post('assignments', [AssignmentController::class, 'store']);
Route::get('assignments', [AssignmentController::class, 'index']);
Route::get('assignments/{id}', [AssignmentController::class, 'show']);

Route::post('complaints/{id}/updates', [ProgressController::class, 'store']);
Route::get('complaints/{id}/updates', [ProgressController::class, 'index']);
Route::patch('complaints/{id}/complete', [ProgressController::class, 'complete']);

Route::post('feedbacks', [FeedbackController::class, 'store']);
Route::get('feedbacks', [FeedbackController::class, 'index']);

Route::get('dashboard/stats', [DashboardController::class, 'stats']);
