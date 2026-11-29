<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Pelanggan membuka ruang chat miliknya
    public function customerConversation(Request $request)
    {
        $chat = Chat::firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        $messages = $chat->messages()
            ->with('sender:id,name,role')
            ->oldest()
            ->get();

        // Tandai pesan dari admin sebagai sudah dibaca
        $chat->messages()
            ->whereHas('sender', function ($query) {
                $query->where('role', 'admin');
            })
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'message' => 'Percakapan berhasil diambil.',
            'data' => [
                'chat' => $chat,
                'messages' => $messages
            ]
        ], 200);
    }

    // Pelanggan mengirim pesan
    public function customerSend(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000'
        ]);

        $chat = Chat::firstOrCreate([
            'user_id' => $request->user()->id
        ]);

        $message = $chat->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => $validated['message']
        ]);

        $chat->update([
            'last_message_at' => now()
        ]);

        return response()->json([
            'message' => 'Pesan berhasil dikirim.',
            'data' => $message->load('sender:id,name,role')
        ], 201);
    }

    // Admin melihat seluruh daftar percakapan
    public function adminIndex()
    {
        $chats = Chat::with([
            'user:id,name,email',
            'messages' => function ($query) {
                $query->latest()->limit(1);
            }
        ])
        ->orderByDesc('last_message_at')
        ->get();

        return response()->json([
            'message' => 'Daftar percakapan berhasil diambil.',
            'data' => $chats
        ], 200);
    }

    // Admin membuka percakapan pelanggan
    public function adminShow($chatId)
    {
        $chat = Chat::with([
            'user:id,name,email',
            'messages.sender:id,name,role'
        ])->findOrFail($chatId);

        // Tandai pesan pelanggan sebagai sudah dibaca
        $chat->messages()
            ->whereHas('sender', function ($query) {
                $query->where('role', 'customer');
            })
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'message' => 'Percakapan berhasil dibuka.',
            'data' => $chat
        ], 200);
    }

    // Admin membalas pesan pelanggan
    public function adminReply(Request $request, $chatId)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000'
        ]);

        $chat = Chat::findOrFail($chatId);

        $message = $chat->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => $validated['message']
        ]);

        $chat->update([
            'last_message_at' => now()
        ]);

        return response()->json([
            'message' => 'Balasan admin berhasil dikirim.',
            'data' => $message->load('sender:id,name,role')
        ], 201);
    }
}