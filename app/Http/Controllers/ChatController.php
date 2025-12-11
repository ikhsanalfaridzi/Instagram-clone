<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Message;
use App\Models\User;

class ChatController extends Controller
{
    // public function sendMessage(Request $request)
    // {
    //     $userMessage = $request->input('message');

    //     // Kirim request ke server Node.js port 5000
    //     $response = Http::post('http://localhost:5000/chat', [
    //         'message' => $userMessage
    //     ]);

    //     $reply = $response->json()['reply'];

    //     return response()->json([
    //         'user' => $userMessage,
    //         'reply' => $reply
    //     ]);
    // }

    public function openChat(User $user)
{
    $messages = Message::where(function($q) use ($user) {
            $q->where('from_user_id', auth()->id())
              ->where('to_user_id', $user->id);
        })
        ->orWhere(function($q) use ($user) {
            $q->where('from_user_id', $user->id)
              ->where('to_user_id', auth()->id());
        })
        ->orderBy('created_at', 'asc')
        ->get();

    return view('messages.user-chat', [
        'user' => $user,
        'messages' => $messages
    ]);
}

public function sendUserMessage(Request $request)
{
    Message::create([
        'from_user_id' => auth()->id(),
        'to_user_id' => $request->to_user_id,
        'message' => $request->message
    ]);

    return back();
}

public function index()
{
    $users = User::where('id', '!=', auth()->id())->get();
    return view('messages.index', compact('users'));
}

public function getChat(User $user)
{
    $auth = auth()->id();

    $messages = Message::where(function($q) use ($auth, $user) {
        $q->where('from_user_id', $auth)
          ->where('to_user_id', $user->id);
    })->orWhere(function($q) use ($auth, $user) {
        $q->where('from_user_id', $user->id)
          ->where('to_user_id', $auth);
    })->orderBy('created_at', 'asc')->get();

    return response()->json($messages);
}

public function sendMessage(Request $request)
{
    $msg = Message::create([
        'from_user_id' => auth()->id(),
        'to_user_id' => $request->user_id,
        'message' => $request->message,
    ]);

    return response()->json($msg);
}

}
