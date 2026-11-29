<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\RideCareNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingManagementController extends Controller
{
    // Menampilkan seluruh booking pelanggan
    public function index()
    {
        $bookings = Booking::with([
            'user:id,name,email,phone',
            'car.category',
            'car.images',
            'payments'
        ])
        ->latest()
        ->get();

        return response()->json([
            'message' => 'Daftar booking berhasil diambil.',
            'data' => $bookings
        ], 200);
    }

    // Melihat detail booking
    public function show($id)
    {
        $booking = Booking::with([
            'user:id,name,email,phone,address',
            'car.category',
            'car.images',
            'payments',
            'transaction',
            'refund'
        ])->findOrFail($id);

        return response()->json([
            'message' => 'Detail booking berhasil diambil.',
            'data' => $booking
        ], 200);
    }

    // Mengubah status booking
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,ongoing,completed,cancelled',
        ]);

        return DB::transaction(function () use ($validated, $id) {

            $booking = Booking::with('payments')
                ->lockForUpdate()
                ->findOrFail($id);

            $currentStatus = $booking->status;
            $newStatus = $validated['status'];

            // Memeriksa status booking
            if (in_array($currentStatus, ['completed', 'cancelled'])) {
                return response()->json([
                    'message' => 'Booking yang sudah selesai atau dibatalkan tidak dapat diubah lagi.'
                ], 409);
            }

            // Memeriksa pembayaran sebelum konfirmasi
            if ($newStatus === 'confirmed') {

                $isPaid = $booking->payments()
                    ->where('status', 'paid')
                    ->exists();

                if (!$isPaid) {
                    return response()->json([
                        'message' => 'Booking belum dapat dikonfirmasi karena pembayaran belum diterima.'
                    ], 409);
                }

                if ($currentStatus !== 'pending') {
                    return response()->json([
                        'message' => 'Hanya booking pending yang dapat dikonfirmasi.'
                    ], 409);
                }
            }

            // Memulai penyewaan
            if ($newStatus === 'ongoing' && $currentStatus !== 'confirmed') {
                return response()->json([
                    'message' => 'Penyewaan hanya dapat dimulai dari booking confirmed.'
                ], 409);
            }

            // Menyelesaikan penyewaan
            if ($newStatus === 'completed') {

                if ($currentStatus !== 'ongoing') {
                    return response()->json([
                        'message' => 'Booking harus berstatus ongoing sebelum diselesaikan.'
                    ], 409);
                }

                if (now()->lt($booking->end_at)) {
                    return response()->json([
                        'message' => 'Waktu penyewaan belum berakhir.'
                    ], 409);
                }
            }

            // Pembatalan langsung hanya untuk booking pending
            if ($newStatus === 'cancelled' && $currentStatus !== 'pending') {
                return response()->json([
                    'message' => 'Booking confirmed harus melalui proses refund jika ingin dibatalkan.'
                ], 409);
            }

            // Memperbarui status booking
            $booking->update([
                'status' => $newStatus
            ]);

            // Menyiapkan data penerima notifikasi
            $booking->loadMissing(['user', 'car']);

            $customer = $booking->user;
            $bookingCode = $booking->booking_code;
            $carName = $booking->car->name;

            // Menentukan isi notifikasi
            $notification = match ($newStatus) {
                'confirmed' => [
                    'Booking Dikonfirmasi',
                    'Booking ' . $bookingCode . ' untuk kendaraan ' . $carName . ' telah dikonfirmasi.',
                ],
                'ongoing' => [
                    'Penyewaan Dimulai',
                    'Penyewaan kendaraan ' . $carName . ' dengan kode booking ' . $bookingCode . ' telah dimulai.',
                ],
                'completed' => [
                    'Penyewaan Selesai',
                    'Penyewaan kendaraan ' . $carName . ' dengan kode booking ' . $bookingCode . ' telah selesai.',
                ],
                'cancelled' => [
                    'Booking Dibatalkan',
                    'Booking ' . $bookingCode . ' telah dibatalkan oleh admin.',
                ],
            };

            // Mengirim notifikasi setelah database berhasil disimpan
            DB::afterCommit(function () use (
                $customer,
                $booking,
                $newStatus,
                $notification
            ) {
                $customer->notify(new RideCareNotification(
                    $notification[0],
                    $notification[1],
                    'booking',
                    [
                        'booking_id' => $booking->id,
                        'booking_code' => $booking->booking_code,
                        'status' => $newStatus,
                    ]
                ));
            });

            return response()->json([
                'message' => 'Status booking berhasil diperbarui.',
                'data' => $booking->fresh()
            ], 200);
        });
    }
}