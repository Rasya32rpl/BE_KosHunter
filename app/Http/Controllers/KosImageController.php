<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\KosImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Tymon\JWTAuth\Facades\JWTAuth;

class KosImageController extends Controller
{
    // 🔹 Tambah gambar (bulk, hanya owner kos)
    public function store(Request $request, $kosId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'file|image|max:2048', // Max 2MB per gambar
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $uploadedImages = [];

        foreach ($request->file('images') as $image) {
            $path = $image->store('kos_images', 'public');
            $img = KosImage::create([
                'kos_id' => $kosId,
                'file' => $path
            ]);
            $uploadedImages[] = $img;
        }

        return response()->json([
            'message' => 'Gambar added successfully',
            'images' => $uploadedImages
        ], 201);
    }

    // 🔹 Hapus gambar spesifik
    public function destroy($kosId, $imageId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $image = KosImage::where('id', $imageId)
            ->where('kos_id', $kosId)
            ->first();

        if (!$image) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        // Hapus file dari storage
        Storage::disk('public')->delete($image->file);
        $image->delete();

        return response()->json(['message' => 'Gambar deleted successfully'], 200);
    }

    // ✅ GET semua gambar kos berdasarkan id kos (public)
    public function getImagesByKos($kosId)
    {
        $kos = Kos::find($kosId);
        if (!$kos) {
            return response()->json(['message' => 'Kos not found'], 404);
        }

        $images = KosImage::where('kos_id', $kosId)->get(['id', 'file']);

        return response()->json([
            'kos_id' => $kos->id,
            'nama_kos' => $kos->name,
            'images' => $images,
        ], 200);
    }

    // ✅ GET semua gambar kos milik owner (khusus owner)
    public function getOwnerKosImages()
{
    $user = JWTAuth::user();

    if ($user->role !== 'owner') {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Ambil semua kos milik owner dengan relasi images
    $kosList = Kos::where('user_id', $user->id)
        ->with('images:id,kos_id,file')
        ->get(['id', 'name']);

    if ($kosList->isEmpty()) {
        return response()->json(['message' => 'No kos found for this owner'], 404);
    }

    $result = $kosList->map(function ($kos) {
        return [
            'kos_id' => $kos->id,
            'nama_kos' => $kos->name,
            'images' => $kos->images->map(function ($img) {
                return [
                    'id' => $img->id,
                    'file' => $img->file,
                    'url' => asset('storage/' . $img->file),
                ];
            }),
        ];
    });

    return response()->json([
        'owner_id' => $user->id,
        'kos_images' => $result,
    ], 200);
}



    // ✅ Update satu gambar kos berdasarkan id gambar
    public function update(Request $request, $kosId, $imageId)
    {
        $user = JWTAuth::user();
        $kos = Kos::findOrFail($kosId);

        if ($user->role !== 'owner' || $kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'image' => 'required|file|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $imageRecord = KosImage::where('id', $imageId)
            ->where('kos_id', $kosId)
            ->first();

        if (!$imageRecord) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        // Hapus file lama dari storage
        Storage::disk('public')->delete($imageRecord->file);

        // Simpan file baru
        $path = $request->file('image')->store('kos_images', 'public');
        $imageRecord->update(['file' => $path]);

        return response()->json([
            'message' => 'Gambar updated successfully',
            'image' => $imageRecord
        ], 200);
    }
}
