<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\ReviewOwner;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class ReviewOwnerController extends Controller
{
    // ✅ Owner memberi balasan ke review tertentu
    public function store(Request $request, $reviewId)
    {
        $user = JWTAuth::user();
        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $review = Review::with('kos')->findOrFail($reviewId);

        if ($review->kos->user_id !== $user->id) {
            return response()->json(['message' => 'You do not own this kos'], 403);
        }

        $validator = Validator::make($request->all(), [
            'reply' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $reply = ReviewOwner::create([
            'review_id' => $reviewId,
            'owner_id' => $user->id,
            'reply' => $request->reply,
        ]);

        return response()->json(['message' => 'Reply added successfully', 'reply' => $reply], 201);
    }

    // ✅ Owner get semua balasan mereka
    public function getMyReplies()
    {
        $user = JWTAuth::user();

        $replies = ReviewOwner::with(['review.kos'])
            ->where('owner_id', $user->id)
            ->get();

        return response()->json($replies, 200);
    }

    // ✅ Owner get balasan by id
    public function show($id)
    {
        $user = JWTAuth::user();
        $reply = ReviewOwner::with('review.kos')->findOrFail($id);

        if ($reply->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($reply, 200);
    }

    // ✅ Owner update balasan
    public function update(Request $request, $id)
    {
        $user = JWTAuth::user();
        $reply = ReviewOwner::findOrFail($id);

        if ($reply->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'reply' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $reply->update(['reply' => $request->reply]);

        return response()->json(['message' => 'Reply updated successfully', 'reply' => $reply], 200);
    }

    // ✅ Owner hapus balasan
    public function destroy($id)
    {
        $user = JWTAuth::user();
        $reply = ReviewOwner::findOrFail($id);

        if ($reply->owner_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $reply->delete();

        return response()->json(['message' => 'Reply deleted successfully'], 200);
    }
}
