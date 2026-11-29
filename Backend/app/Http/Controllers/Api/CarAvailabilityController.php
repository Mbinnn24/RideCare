<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Notifications\RideCareNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarAvailabilityController extends Controller
{
    // Memeriksa ketersediaan kendaraan berdasarkan jadwal
    public function check(Request $request, $carId)
    {
        $validated = $request->validate([
            'start_at' => 'required|date|after:now',
            'end_at' => 'required|date|after:start_at',
        ]);

        $car = Car::findOrFail($carId);

        if (in_array($car->status, ['maintenance', 'sold_out'])) {
            return response()->json([
                'available' => false,
                'message' => 'Kendaraan sedang tidak tersedia.'
            ], 200);
        }

        $conflict = Booking::where('car_id', $car->id)
            ->whereIn('status', ['pending', 'confirmed', 'ongoing'])
            ->where('start_at', '<', $validated['end_at'])
            ->where('end_at', '>', $validated['start_at'])
            ->exists();

        return response()->json([
            'available' => !$conflict,
            'message' => $conflict
                ? 'Kendaraan sudah dipesan pada jadwal tersebut.'
                : 'Kendaraan tersedia pada jadwal tersebut.',
        ], 200);
    }

    // Admin mengubah status operasional kendaraan
    public function updateStatus(Request $request, $carId)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,maintenance,sold_out',
        ]);

        return DB::transaction(function () use ($validated, $carId) {

            $car = Car::whereKey($carId)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['status'];

            // Periksa apakah status benar-benar berubah
            if ($car->status === $newStatus) {
                return response()->json([
                    'message' => 'Status kendaraan tidak mengalami perubahan.',
                    'data' => $car
                ], 200);
            }

            // Mengambil booking mendatang jika kendaraan tidak tersedia
            $affectedBookings = collect();

            if (in_array($newStatus, ['maintenance', 'sold_out'])) {
                $affectedBookings = Booking::with('user')
                    ->where('car_id', $car->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->where('end_at', '>', now())
                    ->get();
            }

            // Memperbarui status kendaraan
            $car->update([
                'status' => $newStatus
            ]);

            // Kirim notifikasi setelah perubahan database berhasil
            if ($affectedBookings->isNotEmpty()) {

                DB::afterCommit(function () use (
                    $affectedBookings,
                    $car,
                    $newStatus
                ) {

                    foreach ($affectedBookings as $booking) {

                        $title = $newStatus === 'maintenance'
                            ? 'Kendaraan Dalam Perawatan'
                            : 'Kendaraan Tidak Tersedia';

                        $message = $newStatus === 'maintenance'
                            ? 'Kendaraan ' . $car->name .
                                ' untuk booking ' . $booking->booking_code .
                                ' sedang dalam perawatan. Silakan hubungi admin.'
                            : 'Kendaraan ' . $car->name .
                                ' untuk booking ' . $booking->booking_code .
                                ' sedang tidak tersedia. Silakan hubungi admin.';

                        $booking->user->notify(
                            new RideCareNotification(
                                $title,
                                $message,
                                'car_status',
                                [
                                    'car_id' => $car->id,
                                    'booking_id' => $booking->id,
                                    'booking_code' => $booking->booking_code,
                                    'status' => $newStatus,
                                ]
                            )
                        );
                    }
                });
            }

            return response()->json([
                'message' => 'Status kendaraan berhasil diperbarui.',
                'data' => $car->fresh()
            ], 200);
        });
    }
}