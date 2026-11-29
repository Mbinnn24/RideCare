<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CarImageController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaymentVerificationController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\RefundController;
use App\Http\Controllers\Api\RefundManagementController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BookingManagementController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\CarAvailabilityController;
use App\Http\Controllers\Api\CarLocationController;
use App\Http\Controllers\Api\NotificationController;

// Registrasi pelanggan
Route::post('/register', [AuthController::class, 'register']);

// Login pelanggan
Route::post('/login', [AuthController::class, 'login']);

// Login admin
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

// Katalog kendaraan
Route::get('/cars', [CarController::class, 'index']);

// Detail kendaraan
Route::get('/cars/{id}', [CarController::class, 'show']);

// Memeriksa ketersediaan kendaraan
Route::get('/cars/{carId}/availability', [CarAvailabilityController::class, 'check']);

// Route untuk semua akun yang sudah login
Route::middleware('auth:sanctum')->group(function () {

    // Profil akun
    Route::get('/profile', [AuthController::class, 'profile']);

    // Melihat profil
    Route::get('/profile', [ProfileController::class, 'show']);

    // Memperbarui profil
    Route::put('/profile', [ProfileController::class, 'update']);

    // Mengubah password
    Route::put('/profile/password', [ProfileController::class, 'changePassword']);

    // Logout akun
    Route::post('/logout', [AuthController::class, 'logout']);

    // Melihat seluruh notifikasi
    Route::get('/notifications', [NotificationController::class, 'index']);

    // Menghitung notifikasi belum dibaca
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);

    // Menandai satu notifikasi sudah dibaca
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);

    // Menandai seluruh notifikasi sudah dibaca
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    // Menghapus notifikasi
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'customer'])->group(function () {
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    // Mengirim pembayaran booking
    Route::post('/bookings/{bookingId}/payments', [PaymentController::class, 'store']);

    // Melihat riwayat pembayaran
    Route::get('/payments', [PaymentController::class, 'index']);

    // Riwayat transaksi pelanggan
    Route::get('/transactions', [TransactionController::class, 'index']);

    // Detail transaksi pelanggan
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);

    // Mengajukan refund
    Route::post('/bookings/{bookingId}/refunds', [RefundController::class, 'store']);

    // Melihat riwayat refund
    Route::get('/refunds', [RefundController::class, 'index']);

    // Pelanggan membuka percakapannya sendiri
    Route::get('/chat', [ChatController::class, 'customerConversation']);

    // Pelanggan mengirim pesan
    Route::post('/chat/messages', [ChatController::class, 'customerSend']);
});

// Fitur khusus admin
Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    // Dashboard admin
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // Melihat seluruh booking
    Route::get('/admin/bookings', [BookingManagementController::class, 'index']);

    // Melihat detail booking
    Route::get('/admin/bookings/{id}', [BookingManagementController::class, 'show']);

    // Mengubah status booking
    Route::put('/admin/bookings/{id}/status', [BookingManagementController::class, 'updateStatus']);

    // Laporan pendapatan dan transaksi
    Route::get('/admin/reports', [ReportController::class, 'index']);

    // Laporan pendapatan bulanan
    Route::get('/admin/reports/monthly', [ReportController::class, 'monthly']);

    // Menambahkan kendaraan
    Route::post('/cars', [CarController::class, 'store']);

    // Mengedit kendaraan
    Route::put('/cars/{id}', [CarController::class, 'update']);

    // Menghapus kendaraan
    Route::delete('/cars/{id}', [CarController::class, 'destroy']);

    // Menerima koordinat GPS kendaraan
    Route::post('/admin/cars/{carId}/locations', [CarLocationController::class, 'store']);

    // Melihat lokasi terakhir seluruh kendaraan
    Route::get('/admin/car-locations', [CarLocationController::class, 'latest']);

    // Melihat riwayat lokasi kendaraan
    Route::get('/admin/cars/{carId}/locations', [CarLocationController::class, 'history']);

    // Mengubah status operasional kendaraan
    Route::put('/admin/cars/{carId}/availability-status', [CarAvailabilityController::class, 'updateStatus']);

    // Melihat seluruh pembayaran pelanggan
    Route::get('/admin/payments', [PaymentVerificationController::class, 'index']);

    // Menerima atau menolak pembayaran
    Route::put('/admin/payments/{id}/verify', [PaymentVerificationController::class, 'verify']);

    // Melihat seluruh pengajuan refund
    Route::get('/admin/refunds', [RefundManagementController::class, 'index']);

    // Menyetujui atau menolak refund
    Route::put('/admin/refunds/{id}/review', [RefundManagementController::class, 'review']);

    // Menandai refund sudah diproses
    Route::put('/admin/refunds/{id}/process', [RefundManagementController::class, 'process']);

    // Admin melihat semua percakapan pelanggan
    Route::get('/admin/chats', [ChatController::class, 'adminIndex']);

    // Admin membuka percakapan tertentu
    Route::get('/admin/chats/{chatId}', [ChatController::class, 'adminShow']);

    // Admin membalas pesan pelanggan
    Route::post('/admin/chats/{chatId}/messages', [ChatController::class, 'adminReply']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
    // Upload foto kendaraan
    Route::post('/cars/{carId}/images', [CarImageController::class, 'store']);
    // Hapus foto kendaraan
    Route::delete('/car-images/{id}', [CarImageController::class, 'destroy']);
});