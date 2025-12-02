<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Kos;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    // ✅ Society buat review berdasarkan kos_id
    public function store(Request $request, $kosId)
    {
        $user = JWTAuth::user();

        if ($user->role !== 'society') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kos = Kos::findOrFail($kosId);

        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $review = Review::create([
            'kos_id' => $kosId,
            'user_id' => $user->id,
            'comment' => $request->comment,
        ]);

        return response()->json(['message' => 'Review added successfully', 'review' => $review], 201);
    }

    // ✅ Society get semua review mereka
    public function getMyReviews()
    {
        $user = JWTAuth::user();

        $reviews = Review::with('kos')
            ->where('user_id', $user->id)
            ->get();

        return response()->json($reviews, 200);
    }

    public function getReviewsByKos($kosId)
{
    $kos = \App\Models\Kos::findOrFail($kosId);

    $reviews = \App\Models\Review::with([
        'user:id,name,role',
        'ownerReply.owner:id,name,role'
    ])
        ->where('kos_id', $kosId)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($reviews, 200);
}

    // ✅ Society get review by id
    public function show($id)
    {
        $user = JWTAuth::user();
        $review = Review::with('kos')->findOrFail($id);

        if ($review->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($review, 200);
    }

    // ✅ Society update review mereka
    public function update(Request $request, $id)
    {
        $user = JWTAuth::user();
        $review = Review::findOrFail($id);

        if ($review->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $review->update(['comment' => $request->comment]);

        return response()->json(['message' => 'Review updated successfully', 'review' => $review], 200);
    }

    // ✅ Society hapus review
    public function destroy($id)
    {
        $user = JWTAuth::user();
        $review = Review::findOrFail($id);

        if ($review->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Review deleted successfully'], 200);
    }
}
