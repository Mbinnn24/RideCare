<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Chat;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    // Statistik utama dashboard admin
    public function index()
    {
        $totalRevenue = Transaction::sum('total_amount');

        $statistics = [
            'total_cars' => Car::count(),

            'available_cars' => Car::where(
                'status',
                'available'
            )->count(),

            'total_customers' => User::where(
                'role',
                'customer'
            )->count(),

            'total_bookings' => Booking::count(),

            'pending_bookings' => Booking::where(
                'status',
                'pending'
            )->count(),

            'confirmed_bookings' => Booking::where(
                'status',
                'confirmed'
            )->count(),

            'ongoing_bookings' => Booking::where(
                'status',
                'ongoing'
            )->count(),

            'completed_bookings' => Booking::where(
                'status',
                'completed'
            )->count(),

            'pending_payments' => Payment::where(
                'status',
                'pending_verification'
            )->count(),

            'total_transactions' => Transaction::count(),

            'total_revenue' => $totalRevenue,

            'pending_refunds' => Refund::where(
                'status',
                'requested'
            )->count(),

            'active_chats' => Chat::where(
                'status',
                'active'
            )->count(),
        ];

        // Lima booking terbaru
        $latestBookings = Booking::with([
            'user:id,name,email',
            'car:id,name,brand'
        ])
        ->latest()
        ->limit(5)
        ->get();

        // Lima transaksi terbaru
        $latestTransactions = Transaction::with([
            'booking.user',
            'booking.car'
        ])
        ->latest('transaction_date')
        ->limit(5)
        ->get();

        return response()->json([
            'message' => 'Data dashboard berhasil diambil.',
            'data' => [
                'statistics' => $statistics,
                'latest_bookings' => $latestBookings,
                'latest_transactions' => $latestTransactions,
            ]
        ], 200);
    }
}