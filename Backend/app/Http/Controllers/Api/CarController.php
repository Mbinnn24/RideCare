<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    // Menampilkan semua kendaraan
    public function index()
    {
        $cars = Car::with(['category', 'images'])
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data kendaraan berhasil diambil.',
            'data' => $cars,
        ], 200);
    }

    // Menampilkan detail kendaraan
    public function show($id)
    {
        $car = Car::with(['category', 'images'])
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail kendaraan berhasil diambil.',
            'data' => $car,
        ], 200);
    }

    // Menambahkan kendaraan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'brand' => 'required|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:2100',
            'seats' => 'required|integer|min:1',
            'transmission' => 'required|string|max:30',
            'fuel_type' => 'nullable|string|max:50',
            'hourly_price' => 'required|numeric|min:0',
            'daily_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|in:available,booked,rented,maintenance,sold_out',
        ]);

        $car = Car::create($validated);

        return response()->json([
            'message' => 'Kendaraan berhasil ditambahkan.',
            'data' => $car,
        ], 201);
    }

    // Mengedit data kendaraan
    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'name' => 'sometimes|required|string|max:150',
            'brand' => 'sometimes|required|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:2100',
            'seats' => 'sometimes|required|integer|min:1',
            'transmission' => 'sometimes|required|string|max:30',
            'fuel_type' => 'nullable|string|max:50',
            'hourly_price' => 'sometimes|required|numeric|min:0',
            'daily_price' => 'sometimes|required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:available,booked,rented,maintenance,sold_out',
        ]);

        $car->update($validated);

        return response()->json([
            'message' => 'Data kendaraan berhasil diperbarui.',
            'data' => $car,
        ], 200);
    }

    // Menghapus data kendaraan
    public function destroy($id)
    {
        $car = Car::findOrFail($id);

        $car->delete();

        return response()->json([
            'message' => 'Kendaraan berhasil dihapus.',
        ], 200);
    }
}
