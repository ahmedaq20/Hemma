<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Person;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ReliefWebDataTablesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_people_data_endpoint_requires_relief_permission(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('relief.people.data'))
            ->assertForbidden();
    }

    public function test_people_data_endpoint_returns_datatables_payload(): void
    {
        $area = Area::create(['name' => 'غزة']);
        $zone = Zone::create(['name' => 'الرمال', 'area_id' => $area->id]);
        $user = User::factory()->create(['area_id' => $area->id]);

        Permission::findOrCreate('view-relief', 'web');
        $user->givePermissionTo('view-relief');

        Person::create([
            'id_number' => '123456789',
            'first_name' => 'محمد',
            'second_name' => 'أحمد',
            'third_name' => 'سعيد',
            'last_name' => 'النجار',
            'status' => 'approved',
            'area_id' => $area->id,
            'zone_id' => $zone->id,
        ]);

        $response = $this->actingAs($user)->getJson(route('relief.people.data', [
            'draw' => 2,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => '123456789'],
        ]));

        $response
            ->assertOk()
            ->assertJsonPath('draw', 2)
            ->assertJsonPath('recordsFiltered', 1)
            ->assertJsonStructure([
                'recordsTotal',
                'recordsFiltered',
                'data' => [
                    '*' => ['id', 'id_number', 'full_name', 'status', 'assignment', 'area', 'zone', 'actions'],
                ],
            ]);
    }
}
