<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use App\Notifications\RideCareNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    // Membuat booking kendaraan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'rental_type' => 'required|in:hourly,daily',
            'start_at' => 'required|date|after:now',
            'end_at' => 'required|date|after:start_at',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {

            // Mengunci data mobil selama pengecekan booking
            $car = Car::whereKey($validated['car_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($car->status !== 'available') {
                return response()->json([
                    'message' => 'Kendaraan sedang tidak tersedia.'
                ], 409);
            }

            $start = \Carbon\Carbon::parse($validated['start_at']);
            $end = \Carbon\Carbon::parse($validated['end_at']);

            // Menghitung durasi dan harga sewa
            $totalMinutes = $start->diffInMinutes($end);

            if ($validated['rental_type'] === 'hourly') {
                $duration = (int) ceil($totalMinutes / 60);

                if ($duration < 5) {
                    return response()->json([
                        'message' => 'Minimal durasi sewa per jam adalah 5 jam.'
                    ], 422);
                }

                $unitPrice = $car->hourly_price;
            } else {
                $duration = (int) ceil($totalMinutes / 1440);
                $unitPrice = $car->daily_price;
            }

            // Memeriksa jadwal yang bertabrakan
            $conflict = Booking::where('car_id', $car->id)
                ->whereIn('status', ['pending', 'confirmed', 'ongoing'])
                ->where('start_at', '<', $end)
                ->where('end_at', '>', $start)
                ->exists();

            if ($conflict) {
                return response()->json([
                    'message' => 'Kendaraan sudah dipesan pada waktu tersebut.'
                ], 409);
            }

            // Membuat data booking
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'car_id' => $car->id,
                'booking_code' => 'RC-' . Str::upper(Str::random(10)),
                'rental_type' => $validated['rental_type'],
                'start_at' => $start,
                'end_at' => $end,
                'duration' => $duration,
                'unit_price' => $unitPrice,
                'total_price' => $duration * $unitPrice,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Menyimpan data pelanggan untuk notifikasi
            $customer = $request->user();

            // Mengirim notifikasi setelah database berhasil disimpan
            DB::afterCommit(function () use ($customer, $booking, $car) {

                // Notifikasi kepada pelanggan
                $customer->notify(new RideCareNotification(
                    'Booking Berhasil',
                    'Pemesanan kendaraan ' . $car->name . ' berhasil dibuat dan menunggu pembayaran.',
                    'booking',
                    [
                        'booking_id' => $booking->id,
                        'booking_code' => $booking->booking_code,
                    ]
                ));

                // Notifikasi kepada seluruh admin
                User::where('role', 'admin')->get()->each(function ($admin) use ($booking, $car) {

                    $admin->notify(new RideCareNotification(
                        'Booking Baru',
                        'Ada pemesanan baru untuk kendaraan ' . $car->name . '.',
                        'booking',
                        [
                            'booking_id' => $booking->id,
                            'booking_code' => $booking->booking_code,
                        ]
                    ));

                });

            });

            return response()->json([
                'message' => 'Booking berhasil dibuat. Silakan lanjutkan pembayaran.',
                'data' => $booking
            ], 201);
        });
    }

    // Menampilkan riwayat booking pelanggan
    public function index(Request $request)
    {
        $bookings = Booking::with([
            'car.category',
            'car.images',
            'payments'
        ])
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get();

        return response()->json([
            'message' => 'Riwayat booking berhasil diambil.',
            'data' => $bookings
        ], 200);
    }

    // Melihat detail booking milik pelanggan
    public function show(Request $request, $id)
    {
        $booking = Booking::with([
            'car.category',
            'car.images',
            'payments',
            'transaction',
            'refund'
        ])
        ->where('user_id', $request->user()->id)
        ->findOrFail($id);

        return response()->json([
            'message' => 'Detail booking berhasil diambil.',
            'data' => $booking
        ], 200);
    }
}