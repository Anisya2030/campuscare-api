<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintSupporter;
use Illuminate\Http\Request;

class SupporterController extends Controller
{
    public function support(Request $request, string $id)
    {
        $request->validate([
            'user_id' => 'required'
        ]);

        $exists = ComplaintSupporter::where(
            'complaint_id',
            $id
        )->where(
            'user_id',
            $request->user_id
        )->exists();

        if ($exists) {
            return response()->json([
                'message' => 'User sudah menjadi supporter'
            ], 400);
        }

        $supporter = ComplaintSupporter::create([
            'complaint_id' => $id,
            'user_id' => $request->user_id
        ]);

        return response()->json([
            'message' => 'Berhasil menjadi supporter',
            'data' => $supporter
        ]);
    }

    public function index(string $id)
    {
        $supporters = ComplaintSupporter::with('user')
            ->where('complaint_id', $id)
            ->get();

        return response()->json($supporters);
    }
}
