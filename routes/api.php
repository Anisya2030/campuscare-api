<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\VerificationController;
use App\Http\Controllers\Api\SupporterController;

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProgressController;

// Complaint
Route::apiResource('complaints', ComplaintController::class);

Route::patch(
    'complaints/{id}/verify',
    [VerificationController::class, 'verify']
);

Route::patch(
    'complaints/{id}/reject',
    [VerificationController::class, 'reject']
);

Route::post(
    'complaints/{id}/support',
    [SupporterController::class, 'support']
);

Route::get(
    'complaints/{id}/supporters',
    [SupporterController::class, 'index']
);

// Assignment
Route::post('assignments', [AssignmentController::class, 'store']);
Route::get('assignments', [AssignmentController::class, 'index']);
Route::get('assignments/{id}', [AssignmentController::class, 'show']);

// Progress Update
Route::post('complaints/{id}/updates', [ProgressController::class, 'store']);
Route::get('complaints/{id}/updates', [ProgressController::class, 'index']);
Route::patch('complaints/{id}/complete', [ProgressController::class, 'complete']);

// Feedback
Route::post('feedbacks', [FeedbackController::class, 'store']);
Route::get('feedbacks', [FeedbackController::class, 'index']);

// Dashboard
Route::get('dashboard/stats', [DashboardController::class, 'stats']);
