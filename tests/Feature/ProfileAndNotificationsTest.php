<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile_information(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Updated User',
            'username' => 'updated_user',
            'email' => 'updated@example.test',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated User',
            'username' => 'updated_user',
            'email' => 'updated@example.test',
        ]);
    }

    public function test_user_can_change_password_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_notification_summary_and_mark_as_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new SystemAlertNotification('تنبيه نظام', 'اختبار الإشعارات'));

        $summary = $this->actingAs($user)->getJson(route('notifications.summary'));
        $summary->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('latest.0.title', 'تنبيه نظام');

        $read = $this->actingAs($user)->postJson(route('notifications.read'));
        $read->assertOk()->assertJsonPath('count', 0);

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_user_can_view_notifications_screen(): void
    {
        $user = User::factory()->create();
        $user->notify(new SystemAlertNotification('تنبيه نظام', 'اختبار الإشعارات'));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('سجل الإشعارات')
            ->assertSee('تنبيه نظام');
    }
}
