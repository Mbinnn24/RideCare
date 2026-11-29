<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Notifications\RideCareNotification;

class PaymentVerificationController extends Controller
{
    // Menampilkan pembayaran yang masuk
    public function index()
    {
        $payments = Payment::with([
            'booking.user',
            'booking.car'
        ])->latest()->get();

        return response()->json([
            'message' => 'Daftar pembayaran berhasil diambil.',
            'data' => $payments
        ], 200);
    }

    // Menerima atau menolak pembayaran
    public function verify(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:paid,rejected',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $id, $request) {

            // Mengambil data pembayaran
            $payment = Payment::with('booking')
                ->lockForUpdate()
                ->findOrFail($id);

            // Memeriksa status pembayaran
            if ($payment->status !== 'pending_verification') {
                return response()->json([
                    'message' => 'Pembayaran ini sudah pernah diverifikasi.'
                ], 409);
            }

            $booking = $payment->booking;

            // Memastikan booking masih pending
            if ($booking->status !== 'pending') {
                return response()->json([
                    'message' => 'Status booking tidak memungkinkan verifikasi pembayaran.'
                ], 409);
            }

            // Memperbarui status pembayaran
            $payment->update([
                'status' => $validated['status'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'notes' => $validated['notes'] ?? $payment->notes,
            ]);

            // Jika pembayaran diterima
            if ($validated['status'] === 'paid') {

                // Mengubah status booking menjadi confirmed
                $booking->update([
                    'status' => 'confirmed'
                ]);

                // Membuat transaksi secara otomatis
                Transaction::create([
                    'booking_id' => $booking->id,
                    'payment_id' => $payment->id,
                    'transaction_code' => 'TRX-' . Str::upper(Str::random(10)),
                    'total_amount' => $payment->amount,
                    'transaction_date' => now(),
                ]);
            }

            // Mengambil data pelanggan dan kendaraan
            $booking->loadMissing(['user', 'car']);

            // Mengirim notifikasi setelah transaksi database berhasil
            DB::afterCommit(function () use ($booking, $payment, $validated) {

                // Notifikasi jika pembayaran diterima
                if ($validated['status'] === 'paid') {

                    $booking->user->notify(new RideCareNotification(
                        'Pembayaran Berhasil',
                        'Pembayaran booking ' . $booking->booking_code . ' telah diterima.',
                        'payment',
                        [
                            'booking_id' => $booking->id,
                            'payment_id' => $payment->id,
                        ]
                    ));

                } else {

                    // Notifikasi jika pembayaran ditolak
                    $booking->user->notify(new RideCareNotification(
                        'Pembayaran Ditolak',
                        'Pembayaran booking ' . $booking->booking_code . ' ditolak. Silakan periksa kembali bukti pembayaran.',
                        'payment',
                        [
                            'booking_id' => $booking->id,
                            'payment_id' => $payment->id,
                        ]
                    ));
                }
            });

            return response()->json([
                'message' => $validated['status'] === 'paid'
                    ? 'Pembayaran berhasil diverifikasi. Booking telah dikonfirmasi.'
                    : 'Pembayaran ditolak.',
                'data' => $payment->fresh()
            ], 200);
        });
    }
}