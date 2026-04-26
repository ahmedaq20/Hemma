<?php

namespace Tests\Feature;

use App\Models\Kitchen;
use App\Models\KitchenOrder;
use App\Models\KitchenResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class KitchensWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_kitchens_index_requires_view_permission(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('kitchens.kitchens.index'));

        $response->assertForbidden();
    }

    public function test_delivering_order_deducts_stock_and_sets_order_delivered(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-kitchens', 'manage-kitchen-orders']);

        $kitchen = Kitchen::create(['name' => 'Kitchen A']);
        $resource = KitchenResource::create([
            'name' => 'Rice',
            'type' => 'food',
            'unit' => 'kg',
        ]);

        DB::table('kitchen_resources')->insert([
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'quantity' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $order = KitchenOrder::create([
            'kitchen_id' => $kitchen->id,
            'status' => 'approved',
        ]);
        $order->items()->create([
            'resource_id' => $resource->id,
            'quantity' => 4,
        ]);

        $response = $this->actingAs($user)->patch(route('kitchens.orders.status', $order), [
            'status' => 'delivered',
        ]);

        $response->assertRedirect(route('kitchens.orders.index'));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'delivered',
        ]);
        $this->assertDatabaseHas('kitchen_resources', [
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'quantity' => 6,
        ]);
        $this->assertDatabaseHas('inventory_logs', [
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'type' => 'out',
            'quantity' => 4,
        ]);
    }

    public function test_updating_stock_threshold_updates_minimum_quantity(): void
    {
        $user = User::factory()->create();
        $this->grantPermissions($user, ['view-kitchens', 'manage-kitchen-inventory']);

        $kitchen = Kitchen::create(['name' => 'Kitchen B']);
        $resource = KitchenResource::create([
            'name' => 'Flour',
            'type' => 'food',
            'unit' => 'kg',
        ]);

        DB::table('kitchen_resources')->insert([
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'quantity' => 20,
            'minimum_quantity' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)->patch(route('kitchens.inventory-logs.threshold'), [
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'minimum_quantity' => 8,
        ]);

        $response->assertRedirect(route('kitchens.inventory-logs.index'));
        $this->assertDatabaseHas('kitchen_resources', [
            'kitchen_id' => $kitchen->id,
            'resource_id' => $resource->id,
            'minimum_quantity' => 8,
        ]);
    }

    private function grantPermissions(User $user, array $permissions): void
    {
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $user->givePermissionTo($permissions);
    }
}
