<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('housing_address')->nullable()->after('displacement_place');
        });

        Schema::table('family_members', function (Blueprint $table) {
            $table->string('housing_address')->nullable()->after('damage_type');
        });
    }

    public function down(): void
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn('housing_address');
        });

        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn('housing_address');
        });
    }
};
