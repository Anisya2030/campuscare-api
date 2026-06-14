<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateAssignmentRequest;
use App\Models\Assignment;
use Illuminate\Http\JsonResponse;

class AssignmentController extends Controller
{
    /**
     * Get all assignments with related complaint and user data.
     */
    public function index(): JsonResponse
    {
        $assignments = Assignment::with(['complaint', 'technician', 'assigner'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data assignments berhasil diambil',
            'data' => $assignments,
        ]);
    }

    /**
     * Store a new assignment linked to an existing complaint.
     */
    public function store(CreateAssignmentRequest $request): JsonResponse
    {
        $assignment = Assignment::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $assignment,
        ], 201);
    }

    /**
     * Show a single assignment by ID.
     */
    public function show(int $id): JsonResponse
    {
        $assignment = Assignment::with(['complaint', 'technician', 'assigner'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Data assignment berhasil diambil',
            'data' => $assignment,
        ]);
    }
}
