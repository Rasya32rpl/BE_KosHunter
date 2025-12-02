<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class BookController extends Controller
{
    // Create booking (oleh society)
    public function store(Request $request, $kosId)
    {
        $user = JWTAuth::user();
        if ($user->role !== 'society') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kos = Kos::findOrFail($kosId);

        // ✅ Tambahan: Cek ketersediaan kamar sebelum booking
        if ($kos->available_rooms <= 0) {
            return response()->json(['message' => 'No available rooms. Booking not allowed.'], 422);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Hitung durasi minimal 1 bulan
        $start = new \DateTime($request->start_date);
        $end = new \DateTime($request->end_date);
        $interval = $start->diff($end);
        if ($interval->days < 30) {
            return response()->json(['message' => 'Booking must be at least 1 month'], 422);
        }

        $book = Book::create([
            'kos_id' => $kosId,
            'user_id' => $user->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Booking created successfully', 'book' => $book], 201);
    }

    // Update status booking (oleh owner kos)
    public function update(Request $request, $bookId)
    {
        $user = JWTAuth::user();
        $book = Book::with('kos')->findOrFail($bookId);
        if ($user->role !== 'owner' || $book->kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // ✅ Tambahan: Owner tidak bisa ubah status jika sudah accept atau reject
        if (in_array($book->status, ['accept', 'reject'])) {
            return response()->json(['message' => 'Cannot change status. Booking already accepted or rejected.'], 422);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:accept,reject',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $oldStatus = $book->status;
        $book->update(['status' => $request->status]);

        // Jika status berubah menjadi accept dan sebelumnya bukan accept, kurangi available_rooms
        if ($request->status === 'accept' && $oldStatus !== 'accept') {
            $kos = $book->kos;
            if ($kos->available_rooms > 0) {
                $kos->available_rooms -= 1; // Asumsi 1 booking = 1 kamar
                $kos->save();
            } else {
                return response()->json(['message' => 'No available rooms left'], 422);
            }
        }

        // Jika status berubah menjadi reject dan sebelumnya accept, tambah kembali available_rooms
        if ($request->status === 'reject' && $oldStatus === 'accept') {
            $kos = $book->kos;
            $kos->available_rooms += 1;
            $kos->save();
        }

        return response()->json(['message' => 'Booking status updated successfully', 'book' => $book], 200);
    }

    // Delete booking (opsional, bisa oleh society atau owner)
    public function destroy($bookId)
    {
        $user = JWTAuth::user();
        $book = Book::with('kos')->findOrFail($bookId);

        if ($user->role === 'society' && $book->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        if ($user->role === 'owner' && $book->kos->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // ✅ Tambahan: Tidak bisa hapus booking jika status = accept
        if ($book->status === 'accept') {
            return response()->json(['message' => 'Cannot delete accepted booking.'], 422);
        }

        $book->delete();

        return response()->json(['message' => 'Booking deleted successfully'], 200);
    }

    public function getSocietyBooks()
    {
        $user = JWTAuth::user();
        if ($user->role !== 'society') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $books = Book::with(['kos.images','kos', 'user'])
            ->where('user_id', $user->id)
            ->get();

        return response()->json($books, 200);
    }

    public function getSocietyBooksByKos($kosId)
    {
        $user = JWTAuth::user();
        if ($user->role !== 'society') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $books = Book::with(['kos', 'user'])
            ->where('user_id', $user->id)
            ->where('kos_id', $kosId)
            ->get();

        return response()->json($books, 200);
    }

    public function getOwnerBooks()
    {
        $user = JWTAuth::user();
        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $books = Book::with(['kos','kos.images', 'user'])
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get();

        return response()->json($books, 200);
    }

    public function getOwnerBookById($bookId)
    {
        $user = JWTAuth::user();
        if ($user->role !== 'owner') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $book = Book::with(['kos', 'kos.images', 'user'])
            ->whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->findOrFail($bookId);

        return response()->json($book, 200);
    }
}
