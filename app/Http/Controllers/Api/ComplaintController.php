<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::with([
            'user',
            'category'
        ])->latest()->get();

        return response()->json($complaints);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'category_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required',
            'location' => 'required'
        ]);

        $complaint = Complaint::create([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Complaint berhasil dibuat',
            'data' => $complaint
        ], 201);
    }

    public function show(string $id)
    {
        $complaint = Complaint::with([
            'user',
            'category',
            'supporters'
        ])->findOrFail($id);

        return response()->json($complaint);
    }

    public function update(Request $request, string $id)
    {
        $complaint = Complaint::findOrFail($id);

        if ($complaint->status !== 'pending') {
            return response()->json([
                'message' => 'Complaint hanya bisa diubah saat status pending'
            ], 400);
        }

        $complaint->update($request->only([
            'title',
            'description',
            'location'
        ]));

        return response()->json([
            'message' => 'Complaint berhasil diupdate',
            'data' => $complaint
        ]);
    }

    public function destroy(string $id)
    {
        $complaint = Complaint::findOrFail($id);

        $complaint->delete();

        return response()->json([
            'message' => 'Complaint berhasil dihapus'
        ]);
    }
}
