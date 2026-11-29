<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Menampilkan ringkasan laporan pendapatan
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $query = Transaction::query();

        if (!empty($validated['start_date'])) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $validated['start_date']
            );
        }

        if (!empty($validated['end_date'])) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $validated['end_date']
            );
        }

        $statistics = [
            'total_revenue' => (clone $query)->sum('total_amount'),

            'total_transactions' => (clone $query)->count(),

            'average_transaction' => (clone $query)->avg('total_amount'),

            'cash_revenue' => (clone $query)
                ->whereHas('payment', function ($payment) {
                    $payment->where('payment_method', 'cash');
                })->sum('total_amount'),

            'bank_transfer_revenue' => (clone $query)
                ->whereHas('payment', function ($payment) {
                    $payment->where('payment_method', 'bank_transfer');
                })->sum('total_amount'),

            'qris_revenue' => (clone $query)
                ->whereHas('payment', function ($payment) {
                    $payment->where('payment_method', 'qris');
                })->sum('total_amount'),
        ];

        $transactions = (clone $query)
            ->with([
                'booking.user:id,name,email',
                'booking.car:id,name,brand',
                'payment'
            ])
            ->latest('transaction_date')
            ->get();

        return response()->json([
            'message' => 'Laporan pendapatan berhasil diambil.',
            'data' => [
                'statistics' => $statistics,
                'transactions' => $transactions,
            ]
        ], 200);
    }

    // Laporan pendapatan per bulan
    public function monthly()
    {
        $reports = Transaction::query()
            ->selectRaw('YEAR(transaction_date) as year')
            ->selectRaw('MONTH(transaction_date) as month')
            ->selectRaw('COUNT(*) as total_transactions')
            ->selectRaw('SUM(total_amount) as total_revenue')
            ->groupByRaw('YEAR(transaction_date), MONTH(transaction_date)')
            ->orderByRaw('YEAR(transaction_date) DESC, MONTH(transaction_date) DESC')
            ->get();

        return response()->json([
            'message' => 'Laporan bulanan berhasil diambil.',
            'data' => $reports
        ], 200);
    }
}