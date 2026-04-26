<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ActivityLogsWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_activity_logs_page_requires_permission(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('access.activity-logs.index'));

        $response->assertForbidden();
    }

    public function test_activity_logs_page_accessible_when_authorized(): void
    {
        $user = User::factory()->create();
        Permission::findOrCreate('view-activity-logs', 'web');
        $user->givePermissionTo('view-activity-logs');

        $response = $this->actingAs($user)->get(route('access.activity-logs.index'));

        $response->assertOk();
        $response->assertSee('سجل العمليات');
    }

    public function test_activity_logs_data_endpoint_returns_datatables_payload(): void
    {
        $user = User::factory()->create();
        Permission::findOrCreate('view-activity-logs', 'web');
        $user->givePermissionTo('view-activity-logs');

        app(ActivityLogService::class)->log('auth.login', $user, null, ['user_id' => $user->id]);

        $response = $this->actingAs($user)->getJson(route('access.activity-logs.data', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]));

        $response
            ->assertOk()
            ->assertJsonPath('draw', 1)
            ->assertJsonStructure([
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['id', 'created_at', 'user', 'action', 'model_type', 'model_id', 'ip', 'details'],
                ],
            ]);
    }

    public function test_activity_log_masks_sensitive_values(): void
    {
        app(ActivityLogService::class)->log('user.updated', null, [
            'password' => 'old-secret',
            'profile' => [
                'remember_token' => 'remember-me',
            ],
        ], [
            'password' => 'new-secret',
            'token' => 'plain-token',
            'name' => 'Massar',
        ]);

        $log = ActivityLog::query()->firstOrFail();

        $this->assertSame('[محجوب]', $log->old_values['password']);
        $this->assertSame('[محجوب]', $log->old_values['profile']['remember_token']);
        $this->assertSame('[محجوب]', $log->new_values['password']);
        $this->assertSame('[محجوب]', $log->new_values['token']);
        $this->assertSame('Massar', $log->new_values['name']);
    }
}
