<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Cycle;
use App\Models\Person;
use App\Models\Project;
use App\Models\User;
use App\Models\Zone;
use App\Services\ProjectService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectServiceStabilizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_removing_from_last_project_in_cycle_detaches_cycle_assignment(): void
    {
        [$area, $zone, $cycle] = $this->createReliefContext();
        $user = User::factory()->create(['area_id' => $area->id]);
        $this->actingAs($user);

        $projectA = Project::create([
            'name' => 'مشروع A',
            'cycle_id' => $cycle->id,
            'beneficiaries_number' => 100,
            'status' => 'open',
        ]);

        $projectB = Project::create([
            'name' => 'مشروع B',
            'cycle_id' => $cycle->id,
            'beneficiaries_number' => 100,
            'status' => 'open',
        ]);

        $person = $this->createPerson($area, $zone, '900000001');

        $timestamp = now();
        DB::table('project_person')->insert([
            ['project_id' => $projectA->id, 'person_id' => $person->id, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['project_id' => $projectB->id, 'person_id' => $person->id, 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ]);
        DB::table('cycle_person')->insert([
            'cycle_id' => $cycle->id,
            'person_id' => $person->id,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        $service = app(ProjectService::class);
        $service->removeBeneficiariesFromProject($projectA, [$person->id]);

        $this->assertDatabaseHas('cycle_person', [
            'cycle_id' => $cycle->id,
            'person_id' => $person->id,
        ]);

        $service->removeBeneficiariesFromProject($projectB, [$person->id]);

        $this->assertDatabaseMissing('cycle_person', [
            'cycle_id' => $cycle->id,
            'person_id' => $person->id,
        ]);
    }

    public function test_filter_assignment_works_without_manual_id_materialization(): void
    {
        [$area, $zone, $cycle] = $this->createReliefContext();
        $user = User::factory()->create(['area_id' => $area->id]);
        $this->actingAs($user);

        $project = Project::create([
            'name' => 'مشروع رمضان',
            'cycle_id' => $cycle->id,
            'beneficiaries_number' => 100,
            'status' => 'open',
        ]);

        $personA = $this->createPerson($area, $zone, '900000011', status: 'approved');
        $personB = $this->createPerson($area, $zone, '900000012', status: 'approved');
        $this->createPerson($area, $zone, '900000013', status: 'not-approved');

        $result = app(ProjectService::class)->assignBeneficiariesByFilters($project, [
            'status' => 'approved',
        ]);

        $this->assertSame(2, $result['assigned_count']);
        $this->assertDatabaseHas('project_person', ['project_id' => $project->id, 'person_id' => $personA->id]);
        $this->assertDatabaseHas('project_person', ['project_id' => $project->id, 'person_id' => $personB->id]);
    }

    private function createReliefContext(): array
    {
        $area = Area::create(['name' => 'منطقة اختبار']);
        $zone = Zone::create(['name' => 'حي اختبار', 'area_id' => $area->id]);
        $cycle = Cycle::create(['name' => 'دورة اختبار']);

        return [$area, $zone, $cycle];
    }

    private function createPerson(Area $area, Zone $zone, string $idNumber, string $status = 'approved'): Person
    {
        return Person::create([
            'id_number' => $idNumber,
            'first_name' => 'اسم',
            'last_name' => 'عائلة',
            'status' => $status,
            'area_id' => $area->id,
            'zone_id' => $zone->id,
        ]);
    }
}

