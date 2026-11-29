<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarLocation;
use Illuminate\Http\Request;

class CarLocationController extends Controller
{
    // Menerima dan menyimpan koordinat GPS kendaraan
    public function store(Request $request, $carId)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
        ]);

        $car = Car::findOrFail($carId);

        $location = CarLocation::create([
            'car_id' => $car->id,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'speed' => $validated['speed'] ?? null,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'message' => 'Lokasi kendaraan berhasil disimpan.',
            'data' => $location
        ], 201);
    }

    // Menampilkan lokasi terakhir seluruh kendaraan
    public function latest()
    {
        $cars = Car::with(['locations' => function ($query) {
            $query->latest('recorded_at')->limit(1);
        }])->get();

        return response()->json([
            'message' => 'Lokasi terakhir kendaraan berhasil diambil.',
            'data' => $cars
        ], 200);
    }

    // Menampilkan riwayat lokasi kendaraan
    public function history($carId)
    {
        $car = Car::findOrFail($carId);

        $locations = $car->locations()
            ->latest('recorded_at')
            ->limit(100)
            ->get();

        return response()->json([
            'message' => 'Riwayat lokasi kendaraan berhasil diambil.',
            'data' => $locations
        ], 200);
    }
}