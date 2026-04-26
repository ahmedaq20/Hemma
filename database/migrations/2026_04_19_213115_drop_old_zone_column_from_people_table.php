<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop the old legacy `zone` enum column from people.
     * The proper zone relationship now uses `zone_id` FK to the zones table.
     */
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            if (Schema::hasColumn('people', 'zone')) {
                $table->dropColumn('zone');
            }
        });
    }

    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->enum('zone', [1, 2, 3, 4, 5, 6, 7, 8])->nullable()->after('area_id');
        });
    }
};
