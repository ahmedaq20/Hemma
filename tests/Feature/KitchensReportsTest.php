<?php

namespace Tests\Feature;

use App\Models\Kitchen;
use App\Models\KitchenResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class KitchensReportsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_kitchens_reports_page_requires_reports_permission(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-kitchens']);

        $response = $this->actingAs($user)->get(route('kitchens.reports.index'));
        $response->assertForbidden();
    }

    public function test_kitchens_reports_export_inventory_csv_when_authorized(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-kitchens', 'view-kitchens-reports']);

        $response = $this->actingAs($user)->get(route('kitchens.reports.export-inventory'));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_kitchens_reports_show_low_stock_alerts(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-kitchens', 'view-kitchens-reports']);

        $kitchen = Kitchen::create(['name' => 'مطبخ الاختبار']);
        $resource = KitchenResource::create([
            'name' => 'أرز',
            'type' => 'food',
            'unit' => 'كغم',
        ]);

        DB::table('kitchen_resources')->insert([
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'quantity' => 2,
            'minimum_quantity' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('kitchens.reports.index'));

        $response->assertOk();
        $response->assertSee('تنبيهات نقص المخزون');
        $response->assertSee('منخفض');
    }

    private function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}
