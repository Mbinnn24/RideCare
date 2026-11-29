<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarImageController extends Controller
{
    // Mengunggah foto kendaraan
    public function store(Request $request, $carId)
    {
        $car = Car::findOrFail($carId);

        $validated = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_primary' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('cars', 'public');

        $isPrimary = $validated['is_primary'] ?? false;

        if ($isPrimary) {
            $car->images()->update(['is_primary' => false]);
        }

        $image = $car->images()->create([
            'image_path' => $path,
            'is_primary' => $isPrimary,
            'sort_order' => $car->images()->count(),
        ]);

        return response()->json([
            'message' => 'Foto kendaraan berhasil diunggah.',
            'data' => $image
        ], 201);
    }

    // Menghapus foto kendaraan
    public function destroy($id)
    {
        $image = CarImage::findOrFail($id);

        Storage::disk('public')->delete($image->image_path);

        $image->delete();

        return response()->json([
            'message' => 'Foto kendaraan berhasil dihapus.'
        ], 200);
    }
}
