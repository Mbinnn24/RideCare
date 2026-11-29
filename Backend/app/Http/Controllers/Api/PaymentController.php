<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Mengirim pembayaran pelanggan
    public function store(Request $request, $bookingId)
    {
        $booking = Booking::where('user_id', $request->user()->id)
            ->findOrFail($bookingId);

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return response()->json([
                'message' => 'Booking ini tidak dapat menerima pembayaran.'
            ], 409);
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer,qris',
            'proof' => 'required_if:payment_method,bank_transfer,qris|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'notes' => 'nullable|string',
        ]);

        // Mencegah pembayaran ganda yang masih menunggu atau sudah diterima
        $existingPayment = $booking->payments()
            ->whereIn('status', ['pending_verification', 'paid'])
            ->exists();

        if ($existingPayment) {
            return response()->json([
                'message' => 'Pembayaran untuk booking ini sudah dikirim atau diterima.'
            ], 409);
        }

        $proofPath = null;

        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')
                ->store('payment-proofs', 'public');
        }

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => $validated['payment_method'],
            'amount' => $booking->total_price,
            'proof_path' => $proofPath,
            'status' => 'pending_verification',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'message' => 'Pembayaran berhasil dikirim. Menunggu verifikasi admin.',
            'data' => $payment
        ], 201);
    }

    // Melihat riwayat pembayaran pelanggan
    public function index(Request $request)
    {
        $payments = Payment::with('booking.car')
            ->whereHas('booking', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Riwayat pembayaran berhasil diambil.',
            'data' => $payments
        ], 200);
    }
}