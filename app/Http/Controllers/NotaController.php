<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Book;
use App\Models\User;

class NotaController extends Controller
{
    public function show($bookingId)
    {
        try {
            // Ambil user dari JWT
            $user = auth()->user();

            // Ambil data booking dengan relasi kos & user (penyewa)
            $booking = Book::with(['kos', 'user'])
                ->where('id', $bookingId)
                ->first();

            if (!$booking) {
                return response()->json(['message' => 'Booking tidak ditemukan'], 404);
            }

            // Ambil owner dari kos (relasi ke users)
            $owner = User::find($booking->kos->user_id);

            // Validasi akses
            $isSociety = $user->id === $booking->user_id;          // society = user yang booking
            $isOwner = $user->id === $booking->kos->user_id;       // owner = user pemilik kos

            if (!$isSociety && !$isOwner) {
                return response()->json(['message' => 'Anda tidak memiliki akses ke nota ini'], 403);
            }

            // Hanya bisa jika status booking 'accept'
            if ($booking->status !== 'accept') {
                return response()->json(['message' => 'Nota hanya tersedia jika status booking sudah accept'], 403);
            }

            // Hitung durasi dan total harga
            $startDate = \Carbon\Carbon::parse($booking->start_date);
            $endDate = \Carbon\Carbon::parse($booking->end_date);
            $months = $startDate->diffInMonths($endDate) ?: 1; // minimal 1 bulan
            $pricePerMonth = (int) $booking->kos->price_per_month;
            $totalPrice = $months * $pricePerMonth;

            // Generate PDF dari Blade
            $pdf = Pdf::loadView('nota', [
                'booking' => $booking,
                'society' => $booking->user,
                'owner' => $owner,
                'kos' => $booking->kos,
                'months' => $months,
                'pricePerMonth' => $pricePerMonth,
                'totalPrice' => $totalPrice,
            ])->setPaper('A4', 'portrait');

            // Nama file
            $filename = 'nota_booking_' . $booking->id . '.pdf';

            // Preview PDF langsung di browser
            return $pdf->stream($filename);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
