<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class KosController extends Controller
{
    // List semua kos (untuk society dan owner, tanpa books)
    public function index(Request $request)
    {
    // Ambil query parameter gender
    $gender = $request->query('gender');

    // Ambil semua kos + relasi
    $query = Kos::with(['fasilities', 'images', 'reviews']);

    // Jika ada filter gender
    if ($gender && in_array($gender, ['male', 'female', 'all'])) {
        $query->where('gender', $gender);
    }

    $kosList = $query->get();

    // Jika tidak ditemukan data
    if ($kosList->isEmpty()) {
        return response()->json(['message' => 'Tidak ada kos yang cocok dengan filter ini'], 404);
    }

    return response()->json($kosList, 200);
    }


    // Detail kos (untuk society dan owner, tanpa books)
    public function show($id)
    {
        $kos = Kos::with(['fasilities', 'images', 'reviews'])->findOrFail($id);
        return response()->json($kos, 200);
    }

    // 🔹 Get kos milik owner (semua)
    public function getOwnerKos()
    {
        $user = JWTAuth::user();

        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kosList = Kos::with(['fasilities', 'images', 'reviews'])
            ->where('user_id', $user->id)
            ->get();

        return response()->json($kosList, 200);
    }

    // 🔹 Get detail kos milik owner (by id)
    public function getOwnerKosById($id)
    {
        $user = JWTAuth::user();

        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kos = Kos::with(['fasilities', 'images', 'reviews'])
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->first();

        if (!$kos) {
            return response()->json(['message' => 'Kos not found or not owned by you'], 404);
        }

        return response()->json($kos, 200);
    }

    // Create kos (hanya owner)
    public function store(Request $request)
    {
        $user = JWTAuth::user();
        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'address' => 'required|string',
            'price_per_month' => 'required|numeric',
            'gender' => 'required|in:male,female,all',
            'description' => 'nullable|string',
            'total_rooms' => 'required|integer|min:1',
            'available_rooms' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        if ($request->available_rooms > $request->total_rooms) {
            return response()->json(['message' => 'Available rooms cannot exceed total rooms'], 422);
        }

        $kos = Kos::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'address' => $request->address,
            'price_per_month' => $request->price_per_month,
            'gender' => $request->gender,
            'description' => $request->description,
            'total_rooms' => $request->total_rooms,
            'available_rooms' => $request->available_rooms,
        ]);

        return response()->json(['message' => 'Kos created successfully', 'kos' => $kos], 201);
    }

    // Update kos (hanya owner miliknya)
    public function update(Request $request, $id)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($id);
        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:100',
            'address' => 'string',
            'price_per_month' => 'numeric',
            'gender' => 'in:male,female,all',
            'description' => 'nullable|string',
            'total_rooms' => 'integer|min:1',
            'available_rooms' => 'integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $request->only(['name', 'address', 'price_per_month', 'gender', 'description', 'total_rooms', 'available_rooms']);
        if (isset($data['total_rooms']) && isset($data['available_rooms']) && $data['available_rooms'] > $data['total_rooms']) {
            return response()->json(['message' => 'Available rooms cannot exceed total rooms'], 422);
        }

        $kos->update($data);

        return response()->json(['message' => 'Kos updated successfully', 'kos' => $kos], 200);
    }

    // Delete kos (hanya owner miliknya)
    public function destroy($id)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($id);
        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kos->fasilities()->delete();
        $kos->images()->delete();
        $kos->books()->delete();
        $kos->reviews()->delete();

        $kos->delete();

        return response()->json(['message' => 'Kos deleted successfully'], 200);
    }
}
