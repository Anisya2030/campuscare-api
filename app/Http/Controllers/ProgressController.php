<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateComplaintUpdateRequest;
use App\Models\Complaint;
use App\Models\ComplaintUpdate;
use Illuminate\Http\JsonResponse;

class ProgressController extends Controller
{
    /**
     * List history updates for a complaint.
     */
    public function index(int $id): JsonResponse
    {
        $complaint = Complaint::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Data progress complaint berhasil diambil',
            'data' => $complaint->updates()->with('updatedBy')->get(),
        ]);
    }

    /**
     * Store a new complaint update and sync complaint status.
     */
    public function store(CreateComplaintUpdateRequest $request, int $id): JsonResponse
    {
        $complaint = Complaint::findOrFail($id);

        $update = $complaint->updates()->create(array_merge(
            $request->validated(),
            ['complaint_id' => $complaint->id],
        ));

        // Update complaint status after adding a progress update.
        $complaint->update(['status' => $request->validated()['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Data progress berhasil disimpan',
            'data' => $update,
        ], 201);
    }

    /**
     * Mark complaint as completed.
     */
    public function complete(int $id): JsonResponse
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => 'completed']);

        return response()->json([
            'success' => true,
            'message' => 'Complaint berhasil diselesaikan',
            'data' => $complaint,
        ]);
    }
}
