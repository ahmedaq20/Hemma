<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Messages\StoreMessageRequest;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Services\MessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function __construct(private readonly MessageService $messageService) {}

    public function index(Request $request): View
    {
        $folder = $request->query('folder', 'inbox');
        $user = $request->user();
        abort_unless($this->messageService->canAccessMailbox($user), 403);

        $messages = $folder === 'sent'
            ? $this->messageService->sentQuery($user)->get()
            : $this->messageService->inboxQuery($user)->get();

        $selectedMessage = null;
        if ($request->filled('message_id')) {
            $selectedMessage = $messages->firstWhere('id', (int) $request->query('message_id'));
        }

        $selectedMessage ??= $messages->first();
        $replyRecipientIds = [];
        $canInlineReply = false;
        if ($selectedMessage instanceof Message) {
            $selectedMessage->load(['sender', 'recipientUsers', 'attachments', 'parent.sender']);

            $replyRecipientIds = $selectedMessage->sender_id === $user->id
                ? $selectedMessage->recipientUsers->pluck('id')->all()
                : [$selectedMessage->sender_id];

            $allowedRecipientIds = $this->messageService->availableRecipients($user)->pluck('id')->all();
            $replyRecipientIds = collect($replyRecipientIds)
                ->map(fn ($id) => (int) $id)
                ->intersect($allowedRecipientIds)
                ->values()
                ->all();

            $canInlineReply = $this->messageService->canReply($user) && ! empty($replyRecipientIds);
        }

        return view('messages.index', [
            'pageTitle' => 'المراسلات',
            'folder' => $folder,
            'messages' => $messages,
            'unreadCount' => $this->messageService->unreadCount($user),
            'sentCount' => $this->messageService->sentQuery($user)->count(),
            'inboxCount' => $this->messageService->inboxQuery($user)->count(),
            'canCompose' => $this->messageService->canSend($user) || $this->messageService->canReply($user),
            'canReply' => $this->messageService->canReply($user),
            'canDelete' => $this->messageService->canDelete($user),
            'selectedMessage' => $selectedMessage,
            'replyRecipientIds' => $replyRecipientIds,
            'canInlineReply' => $canInlineReply,
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($this->messageService->canSend($request->user()) || $this->messageService->canReply($request->user()), 403);

        $replyTo = null;

        if ($request->filled('reply_to')) {
            $replyTo = Message::with(['sender', 'recipientUsers'])->findOrFail($request->integer('reply_to'));
            abort_unless($this->messageService->canAccess($replyTo, $request->user()), 404);
        }

        return view('messages.form', [
            'pageTitle' => 'رسالة جديدة',
            'users' => $this->messageService->availableRecipients($request->user()),
            'replyTo' => $replyTo,
            'formAction' => route('messages.store'),
        ]);
    }

    public function store(StoreMessageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (! empty($data['parent_id'])) {
            abort_unless($this->messageService->canReply($request->user()), 403);
        } else {
            abort_unless($this->messageService->canSend($request->user()), 403);
        }
        $this->messageService->send($request->user(), $data);

        if (! empty($data['return_message_id'])) {
            return redirect()->route('messages.show', $data['return_message_id'])->with('status', 'تم إرسال الرد.');
        }

        return redirect()->route('messages.index', ['folder' => 'sent'])->with('status', 'تم إرسال الرسالة.');
    }

    public function show(Request $request, Message $message): RedirectResponse
    {
        $user = $request->user();
        abort_unless($this->messageService->canAccess($message, $user), 404);

        $this->messageService->markAsRead($message, $user);

        $folder = $message->sender_id === $user->id ? 'sent' : 'inbox';

        return redirect()->route('messages.index', [
            'folder' => $folder,
            'message_id' => $message->id,
        ]);
    }

    public function destroy(Request $request, Message $message): RedirectResponse
    {
        abort_unless($this->messageService->canAccess($message, $request->user()), 404);
        abort_unless($this->messageService->canDelete($request->user()), 403);

        $this->messageService->deleteForUser($message, $request->user());

        return redirect()->route('messages.index')->with('status', 'تم حذف الرسالة من قائمتك.');
    }

    public function downloadAttachment(Request $request, MessageAttachment $attachment)
    {
        $attachment->load('message');
        abort_unless($this->messageService->canAccess($attachment->message, $request->user()), 404);

        return $this->messageService->downloadAttachment($attachment);
    }

    public function unreadSummary(Request $request): JsonResponse
    {
        abort_unless($this->messageService->canAccessMailbox($request->user()), 403);

        return response()->json($this->messageService->unreadSummary($request->user()));
    }
}
