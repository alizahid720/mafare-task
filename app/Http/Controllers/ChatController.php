<?php

namespace OGame\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewChatEvent;
use OGame\Models\Chat;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index() {
        $user = Auth::user();
        $messages = Chat::where(function($query) use ($user) {
            $query->where('recipient_id', $user->id)
                  ->orWhere('message_type', 2)
                  ->orWhere(function($subQuery) use ($user) {
                      $subQuery->where('message_type', 1)
                               ->where('recipient_id', $user->alliance_id);
                  });
        })->orderBy('created_at', 'desc')->limit(10)->get();

        return view('ingame.chat.index', compact('messages'));
    }

    public function store(Request $request) {
        $request->validate([
            'message' => 'required|string',
            'message_type' => 'required|in:0,1,2'
        ]);

        Chat::create([
            'user_id' => Auth::id(),
            'message_type' => $request->message_type,
            'recipient_id' => $request->recipient_id,
            'message' => $request->message
        ]);

        return redirect()->back();
    }

}
