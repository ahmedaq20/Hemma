<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Message;
use App\Models\MessageRecipient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class MessageWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_messages_index_requires_view_messages_permission(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('messages.index'));

        $response->assertForbidden();
    }

    public function test_user_can_send_message_to_same_area_recipient(): void
    {
        $area = Area::create(['name' => 'A']);
        $sender = User::factory()->create(['area_id' => $area->id]);
        $recipient = User::factory()->create(['area_id' => $area->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages']);
        $this->grantPermissions($recipient, ['view-messages']);

        $response = $this->actingAs($sender)->post(route('messages.store'), [
            'recipient_ids' => [$recipient->id],
            'subject' => 'اختبار',
            'content' => '<p>رسالة تجريبية</p>',
        ]);

        $response->assertRedirect(route('messages.index', ['folder' => 'sent']));
        $this->assertDatabaseHas('messages', [
            'sender_id' => $sender->id,
            'subject' => 'اختبار',
        ]);
        $this->assertDatabaseHas('message_recipients', [
            'recipient_id' => $recipient->id,
        ]);
    }

    public function test_user_cannot_send_to_another_area_without_cross_area_permission(): void
    {
        $areaA = Area::create(['name' => 'A']);
        $areaB = Area::create(['name' => 'B']);
        $sender = User::factory()->create(['area_id' => $areaA->id]);
        $recipient = User::factory()->create(['area_id' => $areaB->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages']);
        $this->grantPermissions($recipient, ['view-messages']);

        $response = $this->actingAs($sender)->from(route('messages.create'))->post(route('messages.store'), [
            'recipient_ids' => [$recipient->id],
            'subject' => 'اختبار',
            'content' => '<p>رسالة تجريبية</p>',
        ]);

        $response->assertRedirect(route('messages.create'));
        $response->assertSessionHasErrors('recipient_ids');
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_user_can_send_to_another_area_with_cross_area_permission(): void
    {
        $areaA = Area::create(['name' => 'A']);
        $areaB = Area::create(['name' => 'B']);
        $sender = User::factory()->create(['area_id' => $areaA->id]);
        $recipient = User::factory()->create(['area_id' => $areaB->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages', 'message-cross-area']);
        $this->grantPermissions($recipient, ['view-messages']);

        $response = $this->actingAs($sender)->post(route('messages.store'), [
            'recipient_ids' => [$recipient->id],
            'subject' => 'اختبار عابر',
            'content' => '<p>رسالة تجريبية</p>',
        ]);

        $response->assertRedirect(route('messages.index', ['folder' => 'sent']));
        $this->assertDatabaseHas('messages', [
            'sender_id' => $sender->id,
            'subject' => 'اختبار عابر',
        ]);
    }

    public function test_reply_requires_reply_messages_permission(): void
    {
        $area = Area::create(['name' => 'A']);
        $sender = User::factory()->create(['area_id' => $area->id]);
        $recipient = User::factory()->create(['area_id' => $area->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages']);
        $this->grantPermissions($recipient, ['view-messages']);

        $message = Message::create([
            'sender_id' => $recipient->id,
            'subject' => 'رسالة أصلية',
            'content' => '<p>محتوى</p>',
        ]);
        MessageRecipient::create([
            'message_id' => $message->id,
            'recipient_id' => $sender->id,
        ]);

        $response = $this->actingAs($sender)->post(route('messages.store'), [
            'parent_id' => $message->id,
            'recipient_ids' => [$recipient->id],
            'subject' => 'رد',
            'content' => '<p>رد</p>',
        ]);

        $response->assertForbidden();
    }

    public function test_message_delete_requires_delete_messages_permission(): void
    {
        $area = Area::create(['name' => 'A']);
        $sender = User::factory()->create(['area_id' => $area->id]);
        $recipient = User::factory()->create(['area_id' => $area->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages']);
        $this->grantPermissions($recipient, ['view-messages']);

        $message = Message::create([
            'sender_id' => $sender->id,
            'subject' => 'رسالة للحذف',
            'content' => '<p>محتوى</p>',
        ]);
        $recipientRow = MessageRecipient::create([
            'message_id' => $message->id,
            'recipient_id' => $recipient->id,
        ]);

        $forbidden = $this->actingAs($recipient)->delete(route('messages.destroy', $message));
        $forbidden->assertForbidden();

        $this->grantPermissions($recipient, ['delete-messages']);

        $allowed = $this->actingAs($recipient)->delete(route('messages.destroy', $message));
        $allowed->assertRedirect(route('messages.index'));

        $this->assertDatabaseMissing('message_recipients', [
            'id' => $recipientRow->id,
            'deleted_at' => null,
        ]);
    }

    public function test_show_route_redirects_to_mailbox_and_displays_selected_message_content(): void
    {
        $area = Area::create(['name' => 'A']);
        $sender = User::factory()->create(['area_id' => $area->id]);
        $recipient = User::factory()->create(['area_id' => $area->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages']);
        $this->grantPermissions($recipient, ['view-messages', 'reply-messages']);

        $message = Message::create([
            'sender_id' => $sender->id,
            'subject' => 'رسالة عرض',
            'content' => '<p>محتوى الرسالة المعروض</p>',
        ]);
        MessageRecipient::create([
            'message_id' => $message->id,
            'recipient_id' => $recipient->id,
        ]);

        $response = $this->actingAs($recipient)->get(route('messages.show', $message));
        $response->assertRedirect(route('messages.index', ['folder' => 'inbox', 'message_id' => $message->id]));

        $mailbox = $this->actingAs($recipient)->get(route('messages.index', ['folder' => 'inbox', 'message_id' => $message->id]));
        $mailbox->assertOk();
        $mailbox->assertSee('رسالة عرض');
        $mailbox->assertSee('محتوى الرسالة المعروض');
    }

    public function test_message_content_is_sanitized_before_display(): void
    {
        $area = Area::create(['name' => 'A']);
        $sender = User::factory()->create(['area_id' => $area->id]);
        $recipient = User::factory()->create(['area_id' => $area->id]);

        $this->grantPermissions($sender, ['view-messages', 'send-messages']);
        $this->grantPermissions($recipient, ['view-messages']);

        $this->actingAs($sender)->post(route('messages.store'), [
            'recipient_ids' => [$recipient->id],
            'subject' => 'XSS',
            'content' => '<p>نص آمن</p><script>alert(1)</script><a href="javascript:alert(1)" onclick="alert(1)">رابط</a>',
        ]);

        $message = Message::query()->where('subject', 'XSS')->firstOrFail();

        $this->assertStringNotContainsString('<script', $message->content);
        $this->assertStringNotContainsString('javascript:', $message->content);
        $this->assertStringNotContainsString('onclick', $message->content);

        $mailbox = $this->actingAs($recipient)->get(route('messages.index', ['message_id' => $message->id]));
        $mailbox->assertOk();
        $mailbox->assertSee('نص آمن');
        $mailbox->assertDontSee('alert(1)', false);
    }

    protected function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}
