<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Http\Resources\ConversationResource;

class ConversationController extends Controller
{
    /**
     * Display a listing of the user's conversations
     */
    public function index()
    {
        $conversations = Conversation::where('user_id', auth()->id())
            ->with('messages')
            ->latest()
            ->get();

        return ConversationResource::collection($conversations);
    }

    /**
     * Create a new conversation
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
        ]);

        $conversation = Conversation::create([
            'user_id' => auth()->id(),
            'title'   => $request->title ?? 'New Conversation',
        ]);

        return new ConversationResource($conversation);
    }

    /**
     * Show a specific conversation
     */
    public function show(Conversation $conversation)
    {
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $conversation->load('messages');
        return new ConversationResource($conversation);
    }

    /**
     * Delete a conversation
     */
    public function destroy(Conversation $conversation)
    {
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $conversation->delete();

        return response()->json(['message' => 'Conversation deleted successfully']);
    }
}