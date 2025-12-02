<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\KosFasility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class KosFasilityController extends Controller
{
    // 🔹 Tambah fasilitas (bulk atau single, hanya owner kos)
    public function store(Request $request, $kosId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);
        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'fasilities' => 'required|array',
            'fasilities.*' => 'string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        foreach ($request->fasilities as $fasility) {
            KosFasility::create(['kos_id' => $kosId, 'fasility' => $fasility]);
        }

        return response()->json(['message' => 'Fasilitas added successfully'], 201);
    }

    // 🔹 Update semua fasilitas (hapus lama, tambah baru)
    public function update(Request $request, $kosId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);
        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'fasilities' => 'required|array',
            'fasilities.*' => 'string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Hapus semua fasilitas lama, lalu tambahkan yang baru
        $kos->fasilities()->delete();
        foreach ($request->fasilities as $fasility) {
            KosFasility::create(['kos_id' => $kosId, 'fasility' => $fasility]);
        }

        return response()->json(['message' => 'All fasilitas updated successfully'], 200);
    }

    // 🔹 Update satu fasilitas berdasarkan id fasilitas
    public function updateSingle(Request $request, $kosId, $fasilityId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);
        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $fasility = KosFasility::where('id', $fasilityId)
            ->where('kos_id', $kosId)
            ->first();

        if (!$fasility) {
            return response()->json(['message' => 'Fasilitas not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'fasility' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $fasility->update(['fasility' => $request->fasility]);

        return response()->json(['message' => 'Fasilitas updated successfully', 'fasilitas' => $fasility], 200);
    }

    // 🔹 Delete fasilitas spesifik
    public function destroy($kosId, $fasilityId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);
        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $fasility = KosFasility::where('id', $fasilityId)
            ->where('kos_id', $kosId)
            ->first();

        if (!$fasility) {
            return response()->json(['message' => 'Fasilitas not found'], 404);
        }

        $fasility->delete();

        return response()->json(['message' => 'Fasilitas deleted successfully'], 200);
    }

    // ✅ Get semua fasilitas kos berdasarkan id kos (public: owner & society bisa akses)
    public function getFasilitiesByKos($kosId)
    {
        $kos = Kos::find($kosId);
        if (!$kos) {
            return response()->json(['message' => 'Kos not found'], 404);
        }

        $fasilities = KosFasility::where('kos_id', $kosId)->get();

        return response()->json([
            'kos_id' => $kosId,
            'fasilities' => $fasilities,
        ], 200);
    }

    // ✅ Get fasilitas kos milik owner berdasarkan id kos (validasi kepemilikan)
    public function getOwnerFasilities($kosId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $fasilities = KosFasility::where('kos_id', $kosId)->get();

        return response()->json([
            'kos_id' => $kosId,
            'owner_id' => $user->id,
            'fasilities' => $fasilities,
        ], 200);
    }
}
