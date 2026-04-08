<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        // Redirect based on type
        if ($notification->data['type'] === 'new_message') {
            return redirect()->route('chat.show', $notification->data['sender_id']);
        }

        return redirect()->back();
    }
}
