<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Menampilkan semua notifikasi pengguna
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Notifikasi berhasil diambil.',
            'data' => $notifications
        ], 200);
    }

    // Menampilkan jumlah notifikasi yang belum dibaca
    public function unreadCount(Request $request)
    {
        $count = $request->user()
            ->unreadNotifications()
            ->count();

        return response()->json([
            'message' => 'Jumlah notifikasi belum dibaca berhasil diambil.',
            'unread_count' => $count
        ], 200);
    }

    // Menandai satu notifikasi sebagai sudah dibaca
    public function markAsRead(Request $request, $id)
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return response()->json([
            'message' => 'Notifikasi berhasil ditandai sudah dibaca.'
        ], 200);
    }

    // Menandai seluruh notifikasi sebagai sudah dibaca
    public function markAllAsRead(Request $request)
    {
        $request->user()
            ->unreadNotifications
            ->markAsRead();

        return response()->json([
            'message' => 'Seluruh notifikasi berhasil ditandai sudah dibaca.'
        ], 200);
    }

    // Menghapus satu notifikasi
    public function destroy(Request $request, $id)
    {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($id);

        $notification->delete();

        return response()->json([
            'message' => 'Notifikasi berhasil dihapus.'
        ], 200);
    }
}