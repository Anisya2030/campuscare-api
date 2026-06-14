<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateFeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\JsonResponse;

class FeedbackController extends Controller
{
    /**
     * Get all feedback entries with related complaint and user.
     */
    public function index(): JsonResponse
    {
        $feedbacks = Feedback::with(['complaint', 'user'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data feedback berhasil diambil',
            'data' => $feedbacks,
        ]);
    }

    /**
     * Store a new feedback record for a complaint.
     */
    public function store(CreateFeedbackRequest $request): JsonResponse
    {
        $feedback = Feedback::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $feedback,
        ], 201);
    }
}
