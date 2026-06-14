<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $total = Complaint::count();
        $completed = Complaint::where('status', 'completed')->count();
        $inProgress = Complaint::where('status', 'in_progress')->count();
        $reopened = Complaint::where('status', 'reopened')->count();
        $averageRating = Feedback::avg('rating') ?: 0;

        return response()->json([
            'success' => true,
            'message' => 'Data dashboard berhasil diambil',
            'data' => [
                'total_complaints' => $total,
                'completed_complaints' => $completed,
                'in_progress_complaints' => $inProgress,
                'reopened_complaints' => $reopened,
                'average_rating' => round($averageRating, 2),
            ],
        ]);
    }
}
