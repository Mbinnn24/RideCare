git switch -c beta origin/beta<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Menampilkan riwayat transaksi pelanggan
    public function index(Request $request)
    {
        $transactions = Transaction::with([
            'booking.car',
            'payment'
        ])
        ->whereHas('booking', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
        ->latest('transaction_date')
        ->get();

        return response()->json([
            'message' => 'Riwayat transaksi berhasil diambil.',
            'data' => $transactions
        ], 200);
    }

    // Menampilkan detail transaksi
    public function show(Request $request, $id)
    {
        $transaction = Transaction::with([
            'booking.car.category',
            'booking.car.images',
            'payment'
        ])
        ->whereHas('booking', function ($query) use ($request) {
            $query->where('user_id', $request->user()->id);
        })
        ->findOrFail($id);

        return response()->json([
            'message' => 'Detail transaksi berhasil diambil.',
            'data' => $transaction
        ], 200);
    }
}