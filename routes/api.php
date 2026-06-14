use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\VerificationController;
use App\Http\Controllers\Api\SupporterController;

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
