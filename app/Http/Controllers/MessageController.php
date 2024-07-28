<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $messages = Message::where('recipient_id', \Auth::user()->id)
            ->orderby('created_at', 'desc')->get();
        return view('messages.index', compact('messages'));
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
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'attachments.*' => 'file',
        ]);

        $message = Message::create($request->only(['sender_id', 'recipient_id', 'subject', 'content', 'parent_id']));

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments');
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
        if (is_null($message->read_at)) {
            $message->update(['read_at' => now()]);
        }
        $message->load(['sender', 'recipient', 'attachments']);
        return view('messages.show', compact('message'));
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

    public function markAsRead(Message $message)
    {
        if (is_null($message->read_at)) {
            $message->update(['read_at' => now()]);
        }

        return redirect()->route('messages.index')->with('success', 'Message marked as read.');
    }
}
