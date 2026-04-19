<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Add strategic indexes to improve query performance on frequently accessed columns
     */
    /**
     * Check if an index exists on a given table.
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $result = \Illuminate\Support\Facades\DB::select(
            "SHOW INDEX FROM `{$table}` WHERE Key_name = ?",
            [$indexName]
        );
        return count($result) > 0;
    }

    public function up(): void
    {
        // People table indexes
        Schema::table('people', function (Blueprint $table) {
            if (!$this->indexExists('people', 'idx_people_area')) {
                $table->index('area_id', 'idx_people_area');
            }
            if (!$this->indexExists('people', 'idx_people_zone') && Schema::hasColumn('people', 'zone')) {
                $table->index('zone', 'idx_people_zone');
            }
            if (!$this->indexExists('people', 'idx_people_status')) {
                $table->index('status', 'idx_people_status');
            }
            if (!$this->indexExists('people', 'idx_people_creator')) {
                $table->index('created_by', 'idx_people_creator');
            }
            if (!$this->indexExists('people', 'idx_people_married_check')) {
                $table->index(['social_status', 'wife_id_number'], 'idx_people_married_check');
            }
            if (!$this->indexExists('people', 'idx_people_health_area')) {
                $table->index(['health_status', 'area_id'], 'idx_people_health_area');
            }
            if (!$this->indexExists('people', 'idx_people_id_number')) {
                $table->index('id_number', 'idx_people_id_number');
            }
            if (!$this->indexExists('people', 'idx_people_phone')) {
                $table->index('phone', 'idx_people_phone');
            }
        });

        // Projects table indexes
        Schema::table('projects', function (Blueprint $table) {
            if (!$this->indexExists('projects', 'idx_projects_cycle')) {
                $table->index('cycle_id', 'idx_projects_cycle');
            }
            if (!$this->indexExists('projects', 'idx_projects_created')) {
                $table->index('created_at', 'idx_projects_created');
            }
        });

        // Projects-Persons pivot table
        Schema::table('projects_persons', function (Blueprint $table) {
            if (!$this->indexExists('projects_persons', 'idx_pp_project')) {
                $table->index('project_id', 'idx_pp_project');
            }
            if (!$this->indexExists('projects_persons', 'idx_pp_person')) {
                $table->index('person_id', 'idx_pp_person');
            }
        });

        // Students table indexes
        Schema::table('students', function (Blueprint $table) {
            if (!$this->indexExists('students', 'idx_students_school')) {
                $table->index('school_id', 'idx_students_school');
            }
            if (!$this->indexExists('students', 'idx_students_room')) {
                $table->index('room_id', 'idx_students_room');
            }
        });

        // Schools table indexes
        Schema::table('schools', function (Blueprint $table) {
            if (!$this->indexExists('schools', 'idx_schools_user')) {
                $table->index('user_id', 'idx_schools_user');
            }
        });

        // Users table indexes (only area_id — users has no created_by column)
        Schema::table('users', function (Blueprint $table) {
            if (!$this->indexExists('users', 'idx_users_area')) {
                $table->index('area_id', 'idx_users_area');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            if ($this->indexExists('people', 'idx_people_area'))         $table->dropIndex('idx_people_area');
            if ($this->indexExists('people', 'idx_people_zone'))         $table->dropIndex('idx_people_zone');
            if ($this->indexExists('people', 'idx_people_status'))       $table->dropIndex('idx_people_status');
            if ($this->indexExists('people', 'idx_people_creator'))      $table->dropIndex('idx_people_creator');
            if ($this->indexExists('people', 'idx_people_married_check'))$table->dropIndex('idx_people_married_check');
            if ($this->indexExists('people', 'idx_people_health_area'))  $table->dropIndex('idx_people_health_area');
            if ($this->indexExists('people', 'idx_people_id_number'))    $table->dropIndex('idx_people_id_number');
            if ($this->indexExists('people', 'idx_people_phone'))        $table->dropIndex('idx_people_phone');
        });

        Schema::table('projects', function (Blueprint $table) {
            if ($this->indexExists('projects', 'idx_projects_cycle'))   $table->dropIndex('idx_projects_cycle');
            if ($this->indexExists('projects', 'idx_projects_created')) $table->dropIndex('idx_projects_created');
        });

        Schema::table('projects_persons', function (Blueprint $table) {
            if ($this->indexExists('projects_persons', 'idx_pp_project')) $table->dropIndex('idx_pp_project');
            if ($this->indexExists('projects_persons', 'idx_pp_person'))  $table->dropIndex('idx_pp_person');
        });

        Schema::table('students', function (Blueprint $table) {
            if ($this->indexExists('students', 'idx_students_school')) $table->dropIndex('idx_students_school');
            if ($this->indexExists('students', 'idx_students_room'))   $table->dropIndex('idx_students_room');
        });

        Schema::table('schools', function (Blueprint $table) {
            if ($this->indexExists('schools', 'idx_schools_user')) $table->dropIndex('idx_schools_user');
        });

        Schema::table('users', function (Blueprint $table) {
            if ($this->indexExists('users', 'idx_users_area')) $table->dropIndex('idx_users_area');
        });
    }
};
