<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $users = User::where('id', '!=', $user->id)->get();

        return view('chat.index', compact('users'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $users = User::where('id', '!=', $user->id)->get();
        $friend = User::findOrFail($id);

        // Fetch messages between $user and $friend
        $messages = Message::where(function ($query) use ($user, $id) {
            $query->where('sender_id', $user->id)->where('receiver_id', $id);
        })->orWhere(function ($query) use ($user, $id) {
            $query->where('sender_id', $id)->where('receiver_id', $user->id);
        })->orderBy('created_at', 'asc')->get();

        // Mark incoming messages as read
        Message::where('sender_id', $id)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.show', compact('users', 'friend', 'messages'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $user = Auth::user();

        $message = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $id,
            'content' => $request->input('content'),
        ]);

        // Send notification
        $receiver = User::find($id);
        if ($receiver) {
            $receiver->notify(new \App\Notifications\NewMessageNotification($message));
        }

        return redirect()->route('chat.show', $id);
    }
}
