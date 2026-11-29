<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Refund;
use App\Models\User;
use App\Notifications\RideCareNotification;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    // Mengajukan refund
    public function store(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'reason' => 'required|string|min:5',
        ]);

        $booking = Booking::with('payments')
            ->where('user_id', $request->user()->id)
            ->findOrFail($bookingId);

        // Booking harus sudah dikonfirmasi
        if ($booking->status !== 'confirmed') {
            return response()->json([
                'message' => 'Refund hanya dapat diajukan untuk booking yang sudah dikonfirmasi.'
            ], 409);
        }

        // Booking belum boleh dimulai
        if ($booking->start_at->isPast()) {
            return response()->json([
                'message' => 'Refund tidak dapat diajukan karena waktu sewa sudah dimulai.'
            ], 409);
        }

        // Memeriksa batas waktu pengajuan
        $deadlineHours = $booking->rental_type === 'hourly' ? 3 : 5;
        $deadline = $booking->start_at->copy()->subHours($deadlineHours);

        if (now()->greaterThanOrEqualTo($deadline)) {
            return response()->json([
                'message' => "Pengajuan refund harus dilakukan lebih dari {$deadlineHours} jam sebelum waktu sewa dimulai."
            ], 422);
        }

        // Memastikan pembayaran sudah diterima
        $payment = $booking->payments()
            ->where('status', 'paid')
            ->latest()
            ->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Refund hanya dapat diajukan untuk pembayaran yang sudah diterima.'
            ], 409);
        }

        // Memastikan belum pernah mengajukan refund
        if (Refund::where('booking_id', $booking->id)->exists()) {
            return response()->json([
                'message' => 'Booking ini sudah memiliki pengajuan refund.'
            ], 409);
        }

        // Menyimpan pengajuan refund
        $refund = Refund::create([
            'booking_id' => $booking->id,
            'amount_requested' => $payment->amount,
            'reason' => $validated['reason'],
            'status' => 'requested',
            'requested_at' => now(),
        ]);

        // Mengirim notifikasi kepada seluruh admin
        User::where('role', 'admin')->get()->each(function ($admin) use ($booking, $refund) {

            $admin->notify(new RideCareNotification(
                'Pengajuan Refund Baru',
                'Pelanggan mengajukan refund untuk booking ' . $booking->booking_code . '.',
                'refund',
                [
                    'booking_id' => $booking->id,
                    'refund_id' => $refund->id,
                    'booking_code' => $booking->booking_code,
                ]
            ));

        });

        return response()->json([
            'message' => 'Pengajuan refund berhasil dikirim dan menunggu pemeriksaan admin.',
            'data' => $refund
        ], 201);
    }

    // Melihat riwayat refund pelanggan
    public function index(Request $request)
    {
        $refunds = Refund::with('booking.car')
            ->whereHas('booking', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Riwayat refund berhasil diambil.',
            'data' => $refunds
        ], 200);
    }
}