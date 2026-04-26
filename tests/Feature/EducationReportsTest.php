<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class EducationReportsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_education_reports_page_requires_reports_permission(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education']);

        $response = $this->actingAs($user)->get(route('education.reports.index'));

        $response->assertForbidden();
    }

    public function test_education_reports_exports_csv_when_authorized(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-education', 'view-education-reports']);

        $response = $this->actingAs($user)->get(route('education.reports.export-attendance'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    private function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}

