<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->json('boundary_coordinates')->nullable()->after('name');
            $table->decimal('center_lat', 10, 7)->nullable()->after('boundary_coordinates');
            $table->decimal('center_lng', 10, 7)->nullable()->after('center_lat');
        });
    }

    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->dropColumn(['boundary_coordinates', 'center_lat', 'center_lng']);
        });
    }
};
