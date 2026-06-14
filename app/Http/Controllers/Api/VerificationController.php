<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function verify(Request $request, string $id)
    {
        $request->validate([
            'priority' => 'required|in:low,medium,high,critical'
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'status' => 'verified',
            'priority' => $request->priority,
            'verified_at' => now()
        ]);

        return response()->json([
            'message' => 'Complaint berhasil diverifikasi',
            'data' => $complaint
        ]);
    }

    public function reject(string $id)
    {
        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'status' => 'rejected'
        ]);

        return response()->json([
            'message' => 'Complaint ditolak',
            'data' => $complaint
        ]);
    }
}
