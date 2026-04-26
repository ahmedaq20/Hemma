<?php

namespace App\Services;

use App\Events\MessageCreated;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\MessageRecipient;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MessageService
{
    public function __construct(private readonly ActivityLogService $activityLog) {}

    public function canAccessMailbox(User $user): bool
    {
        return $user->can('view-messages');
    }

    public function canSend(User $user): bool
    {
        return $user->can('send-messages');
    }

    public function canReply(User $user): bool
    {
        return $user->can('reply-messages');
    }

    public function canDelete(User $user): bool
    {
        return $user->can('delete-messages');
    }

    public function canMessageAcrossAreas(User $user): bool
    {
        return $user->can('message-cross-area');
    }

    public function availableRecipients(User $sender): Collection
    {
        $query = User::query()
            ->whereKeyNot($sender->id)
            ->when(
                ! $this->canMessageAcrossAreas($sender),
                fn (Builder $builder) => $builder->where('area_id', $sender->area_id)
            )
            ->orderBy('name');

        return $query->get()->filter(fn (User $recipient) => $this->canReceiveMessages($recipient))->values();
    }

    public function inboxQuery(User $user): Builder
    {
        return Message::query()
            ->with([
                'sender',
                'attachments',
                'recipients' => fn ($query) => $query
                    ->where('recipient_id', $user->id),
            ])
            ->whereHas('recipients', fn (Builder $query) => $query
                ->where('recipient_id', $user->id)
                ->whereNull('deleted_at'))
            ->latest();
    }

    public function sentQuery(User $user): Builder
    {
        return Message::query()
            ->with(['recipientUsers', 'attachments'])
            ->where('sender_id', $user->id)
            ->whereNull('sender_deleted_at')
            ->latest();
    }

    public function unreadCount(User $user): int
    {
        if (! $this->canAccessMailbox($user)) {
            return 0;
        }

        return MessageRecipient::query()
            ->where('recipient_id', $user->id)
            ->whereNull('deleted_at')
            ->whereNull('read_at')
            ->count();
    }

    public function unreadSummary(User $user): array
    {
        if (! $this->canAccessMailbox($user)) {
            return [
                'count' => 0,
                'latest' => [],
            ];
        }

        $messages = Message::query()
            ->with(['sender'])
            ->whereHas('recipients', fn (Builder $query) => $query
                ->where('recipient_id', $user->id)
                ->whereNull('deleted_at')
                ->whereNull('read_at'))
            ->latest()
            ->limit(5)
            ->get();

        return [
            'count' => $this->unreadCount($user),
            'latest' => $messages->map(fn (Message $message) => [
                'id' => $message->id,
                'subject' => $message->subject,
                'sender' => $message->sender?->name,
            ])->values()->all(),
        ];
    }

    public function send(User $sender, array $data): Message
    {
        $isReply = ! empty($data['parent_id']);

        if ($isReply && ! $this->canReply($sender)) {
            throw ValidationException::withMessages([
                'recipient_ids' => __('لا تملك صلاحية الرد على الرسائل.'),
            ]);
        }

        if (! $isReply && ! $this->canSend($sender)) {
            throw ValidationException::withMessages([
                'recipient_ids' => __('لا تملك صلاحية إرسال الرسائل.'),
            ]);
        }

        $recipientIds = collect($data['recipient_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === $sender->id)
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            throw ValidationException::withMessages([
                'recipient_ids' => __('يجب اختيار مستلم واحد على الأقل غير المرسل نفسه.'),
            ]);
        }

        $allowedRecipients = $this->resolveAllowedRecipients($sender, $recipientIds);

        return DB::transaction(function () use ($sender, $data, $recipientIds, $allowedRecipients) {
            $message = Message::create([
                'sender_id' => $sender->id,
                'subject' => $data['subject'],
                'content' => HtmlSanitizer::clean($data['content']),
                'parent_id' => $data['parent_id'] ?? null,
            ]);

            $now = now();
            $message->recipients()->createMany(
                $recipientIds->map(fn ($recipientId) => [
                    'recipient_id' => $recipientId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all()
            );

            foreach (($data['attachments'] ?? []) as $file) {
                if ($file instanceof UploadedFile) {
                    $this->storeAttachment($message, $file);
                }
            }

            $this->activityLog->log('message.sent', $message, null, [
                'recipient_ids' => $recipientIds->all(),
                'subject' => $message->subject,
            ]);

            $allowedRecipients->each(function (User $recipient) use ($message, $sender) {
                $recipient->notify(new NewMessageNotification($message, $sender));
                broadcast(new MessageCreated($message, $recipient, $sender->name))->toOthers();
            });

            return $message->load(['sender', 'recipientUsers', 'attachments']);
        });
    }

    public function markAsRead(Message $message, User $user): void
    {
        MessageRecipient::query()
            ->where('message_id', $message->id)
            ->where('recipient_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function canAccess(Message $message, User $user): bool
    {
        if ($message->sender_id === $user->id && $message->sender_deleted_at === null) {
            return true;
        }

        return MessageRecipient::query()
            ->where('message_id', $message->id)
            ->where('recipient_id', $user->id)
            ->whereNull('deleted_at')
            ->exists();
    }

    public function deleteForUser(Message $message, User $user): void
    {
        if ($message->sender_id === $user->id) {
            $old = $message->toArray();
            $message->forceFill(['sender_deleted_at' => now()])->save();
            $this->activityLog->log('message.deleted.sender', $message, $old, $message->fresh()->toArray());
            return;
        }

        $recipient = MessageRecipient::query()
            ->where('message_id', $message->id)
            ->where('recipient_id', $user->id)
            ->first();

        if ($recipient) {
            $old = $recipient->toArray();
            $recipient->forceFill(['deleted_at' => now()])->save();
            $this->activityLog->log('message.deleted.recipient', $message, $old, $recipient->fresh()->toArray());
        }
    }

    protected function storeAttachment(Message $message, UploadedFile $file): MessageAttachment
    {
        $path = $file->store('messages');

        return $message->attachments()->create([
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    public function downloadAttachment(MessageAttachment $attachment)
    {
        if (Storage::exists($attachment->file_path)) {
            return Storage::download($attachment->file_path, $attachment->original_name);
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->original_name);
    }

    protected function resolveAllowedRecipients(User $sender, \Illuminate\Support\Collection $recipientIds): Collection
    {
        $recipients = User::query()
            ->whereIn('id', $recipientIds)
            ->get()
            ->keyBy('id');

        $invalidRecipients = $recipientIds->filter(function (int $recipientId) use ($sender, $recipients) {
            $recipient = $recipients->get($recipientId);

            return ! $recipient || ! $this->canSendToRecipient($sender, $recipient);
        });

        if ($invalidRecipients->isNotEmpty()) {
            throw ValidationException::withMessages([
                'recipient_ids' => __('توجد أسماء محددة لا يمكنك مراسلتها وفق الصلاحيات أو نطاق المنطقة.'),
            ]);
        }

        return $recipients->values();
    }

    protected function canSendToRecipient(User $sender, User $recipient): bool
    {
        if ($sender->is($recipient) || ! $this->canReceiveMessages($recipient)) {
            return false;
        }

        if ($this->canMessageAcrossAreas($sender)) {
            return true;
        }

        return (int) $sender->area_id === (int) $recipient->area_id;
    }

    protected function canReceiveMessages(User $recipient): bool
    {
        return $recipient->can('view-messages');
    }
}
