<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Events\MessageSent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show($receiverId, Request $request)
    {
        $receiver = User::findOrFail($receiverId);
        $authId = Auth::id();
        $product = null;

        if ($request->has('product_id')) {
            $product = Product::find($request->product_id);
        }

        if (!$product) {
            $lastMessageWithProduct = Message::where(function($q) use ($authId, $receiverId) {
                    $q->where('sender_id', $authId)->where('receiver_id', $receiverId);
                })
                ->orWhere(function($q) use ($authId, $receiverId) {
                    $q->where('sender_id', $receiverId)->where('receiver_id', $authId);
                })
                ->whereNotNull('product_id')
                ->latest()
                ->first();

            if ($lastMessageWithProduct) {
                $product = $lastMessageWithProduct->product;
            }
        }

        Message::where('sender_id', $receiverId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat', [
            'receiverId' => $receiverId,
            'receiverName' => $receiver->name,
            'product' => $product 
        ]);
    }

    public function fetchMessages($receiverId)
    {
        return Message::where(function($q) use ($receiverId) {
                $q->where('sender_id', Auth::id())->where('receiver_id', $receiverId);
            })->orWhere(function($q) use ($receiverId) {
                $q->where('sender_id', $receiverId)->where('receiver_id', Auth::id());
            })
            ->with(['sender', 'product']) 
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function sendMessage(Request $request)
    {
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'product_id' => $request->product_id, 
        ]);
        $message->load('product');
        broadcast(new MessageSent($message))->toOthers();
        return response()->json(['status' => 'Message Sent!', 'message' => $message]);
    }

    public function home()
    {
        $userId = Auth::id();
        $messages = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get();
        $chats = $messages->map(function ($message) use ($userId) {
            return $message->sender_id === $userId ? $message->receiver : $message->sender;
        })->filter()->unique('id');
        return view('chat-home', compact('chats'));
    }
}