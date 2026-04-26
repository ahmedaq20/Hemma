<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class EducationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_schools_index_requires_view_education_permission(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/education/schools');

        $response->assertForbidden();
    }

    public function test_user_can_create_school_with_manage_schools_permission(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education', 'manage-schools']);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/education/schools', [
            'name' => 'مدرسة القيم',
            'status' => 'active',
            'max_students_per_room' => 40,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('schools', ['name' => 'مدرسة القيم']);
        $this->assertDatabaseHas('school_settings', ['max_students_per_room' => 40]);
    }

    private function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}
