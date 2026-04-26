<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id(); // Get the authenticated user's ID

        $messages = Message::whereHas('recipients', function ($query) use ($userId) {
            $query->where('recipient_id', $userId);
            $query->where('parent_id', null);
        })->orderby('created_at', 'desc')->get();

        return view('dashboard.messages.index', compact('messages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::get(['id', 'name']);
        return view('messages.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sender_id' => 'required|exists:users,id',
            'recipient_id' => 'required|array|min:1',
            'recipient_id.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'string',
        ]);

        $content = $this->sanitizeHtml($request->content);
        $message = Message::create([
            'sender_id' => $request->sender_id,
            'subject' => $request->subject,
            'content' => $content,
            'parent_id' => $request->parent_id,
        ]);

        // Attach the recipients
        $message->recipients()->attach($request->recipient_id);


        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                // Generate a unique file name with original name and current timestamp
                $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();
                $uniqueFileName = $filename . '_' . time() . '.' . $extension;

                // Store the file in the public disk
                $path = $file->storeAs('attachments', $uniqueFileName, 'public');

                // Save the file path in the database
                Attachment::create([
                    'message_id' => $message->id,
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('messages.index')->with('success', 'Message sent successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message)
    {
        $this->updateReadTimestamp($message);
        $message->load(['sender', 'recipients', 'attachments']);
        $users = User::get(['id', 'name']);
        return view('messages.show', compact('message', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
//    public function edit(Message $message)
//    {
//        return view('messages.edit', compact('message'));
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(Request $request, Message $message)
//    {
//        $request->validate([
//            'subject' => 'required|string|max:255',
//            'content' => 'required|string',
//            'attachments.*' => 'file',
//        ]);
//
//        $message->update($request->only(['subject', 'content']));
//
//        if ($request->hasFile('attachments')) {
//            foreach ($request->file('attachments') as $file) {
//                $path = $file->store('attachments');
//                Attachment::create([
//                    'message_id' => $message->id,
//                    'file_path' => $path,
//                ]);
//            }
//        }
//
//        return redirect()->route('messages.index')->with('success', 'Message updated successfully.');
//    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Message deleted successfully.');
    }

    /**
     * Sanitize HTML content to prevent XSS.
     * Strips disallowed tags, then removes dangerous attributes
     * such as event handlers (on*) and javascript: URIs.
     */
    private function sanitizeHtml(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        // 1. Strip all tags except a safe whitelist
        $allowed = '<p><br><b><i><u><strong><em><ul><ol><li>'
            . '<h1><h2><h3><h4><h5><h6><a><img>'
            . '<table><tr><td><th><thead><tbody>'
            . '<span><div><hr><blockquote>';
        $html = strip_tags($html, $allowed);

        // 2. Remove all on* event handler attributes (onclick, onload, onerror …)
        $html = preg_replace('/\s+on\w+\s*=\s*(["\']).*?\1/i', '', $html);
        $html = preg_replace('/\s+on\w+\s*=\s*[^\s>]+/i', '', $html);

        // 3. Remove javascript: and data: URIs from href / src attributes
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*(javascript|data|vbscript):[^"\']*\2/i', '$1=$2#$2', $html);

        return $html;
    }

    /**
     * Mark a message as read via HTTP PATCH route.
     */
    public function markAsRead(Message $message)
    {
        $this->updateReadTimestamp($message);
        return redirect()->route('messages.index');
    }

    /**
     * Internal helper: record the read timestamp for the authenticated user.
     */
    private function updateReadTimestamp(Message $message): void
    {
        DB::table('message_recipients')
            ->where('message_id', $message->id)
            ->where('recipient_id', Auth::id())
            ->update(['read_at' => now()]);
    }
}
