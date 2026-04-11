<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\File;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\MessageResource;

class MessageController extends Controller
{
    /**
     * Display a listing of messages in a conversation
     */
    public function index(Conversation $conversation)
    {
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $messages = $conversation->messages()->latest()->get();

        return MessageResource::collection($messages);
    }

    /**
     * Store a new message (supports text + code paste + file upload)
     */
    public function store(Request $request, Conversation $conversation)
    {
        if ($conversation->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content'      => 'nullable|string',
            'code_content' => 'nullable|string',
            'file'         => 'nullable|file|max:10240',
            'role'         => 'required|in:user,assistant',
        ]);

        $fileId      = null;
        $codeContent = $request->code_content;

        // Handle file upload
        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $path = $uploadedFile->store('chat_files', 'public');

            $savedFile = File::create([
                'user_id'    => auth()->id(),
                'project_id' => null,
                'name'       => $uploadedFile->getClientOriginalName(),
                'path'       => $path,
                'mime_type'  => $uploadedFile->getMimeType(),
                'size'       => $uploadedFile->getSize(),
            ]);

            $fileId      = $savedFile->id;
            $codeContent = Storage::disk('public')->get($path);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'role'            => $request->role,
            'content'         => $request->content,
            'code_content'    => $codeContent,
            'file_id'         => $fileId,
        ]);

        $message->load('file');

        return new MessageResource($message);
    }
}