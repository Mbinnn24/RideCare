<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Notifications\RideCareNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefundManagementController extends Controller
{
    // Menampilkan seluruh pengajuan refund
    public function index()
    {
        $refunds = Refund::with([
            'booking.user',
            'booking.car'
        ])->latest()->get();

        return response()->json([
            'message' => 'Daftar pengajuan refund berhasil diambil.',
            'data' => $refunds
        ], 200);
    }

    // Menyetujui atau menolak refund
    public function review(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'amount_approved' => 'required_if:status,approved|nullable|numeric|min:0',
            'admin_notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $id, $request) {

            $refund = Refund::with('booking.user')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($refund->status !== 'requested') {
                return response()->json([
                    'message' => 'Pengajuan refund sudah pernah diperiksa.'
                ], 409);
            }

            if ($validated['status'] === 'approved') {
                if ($validated['amount_approved'] > $refund->amount_requested) {
                    return response()->json([
                        'message' => 'Nominal refund tidak boleh melebihi jumlah yang diminta.'
                    ], 422);
                }

                $refund->amount_approved = $validated['amount_approved'];
            }

            $refund->status = $validated['status'];
            $refund->reviewed_by = $request->user()->id;
            $refund->reviewed_at = now();
            $refund->admin_notes = $validated['admin_notes'] ?? null;
            $refund->save();

            $booking = $refund->booking;

            // Mengirim notifikasi setelah transaksi berhasil
            DB::afterCommit(function () use ($refund, $booking) {

                if ($refund->status === 'approved') {

                    $booking->user->notify(new RideCareNotification(
                        'Refund Disetujui',
                        'Pengajuan refund booking ' . $booking->booking_code . ' telah disetujui. Dana menunggu proses pengembalian.',
                        'refund',
                        [
                            'booking_id' => $booking->id,
                            'refund_id' => $refund->id,
                        ]
                    ));

                } else {

                    $booking->user->notify(new RideCareNotification(
                        'Refund Ditolak',
                        'Pengajuan refund booking ' . $booking->booking_code . ' ditolak oleh admin.',
                        'refund',
                        [
                            'booking_id' => $booking->id,
                            'refund_id' => $refund->id,
                        ]
                    ));
                }
            });

            return response()->json([
                'message' => $validated['status'] === 'approved'
                    ? 'Pengajuan refund berhasil disetujui.'
                    : 'Pengajuan refund berhasil ditolak.',
                'data' => $refund
            ], 200);
        });
    }

    // Menandai pengembalian dana sudah dilakukan
    public function process($id)
    {
        return DB::transaction(function () use ($id) {

            $refund = Refund::with('booking.user')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($refund->status !== 'approved') {
                return response()->json([
                    'message' => 'Hanya refund yang sudah disetujui yang dapat diproses.'
                ], 409);
            }

            $refund->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);

            $booking = $refund->booking;

            $payment = $booking->payments()
                ->where('status', 'paid')
                ->latest()
                ->first();

            if ($payment) {
                $payment->update([
                    'status' => 'refunded'
                ]);
            }

            $booking->update([
                'status' => 'cancelled'
            ]);

            // Mengirim notifikasi setelah transaksi berhasil
            DB::afterCommit(function () use ($refund, $booking) {

                $booking->user->notify(new RideCareNotification(
                    'Refund Selesai',
                    'Pengembalian dana booking ' . $booking->booking_code . ' telah selesai diproses.',
                    'refund',
                    [
                        'booking_id' => $booking->id,
                        'refund_id' => $refund->id,
                    ]
                ));

            });

            return response()->json([
                'message' => 'Refund berhasil ditandai sudah diproses.',
                'data' => $refund->fresh()
            ], 200);
        });
    }
}