<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('name_en')->after('name')->nullable();
            $table->string('last_address')->after('phone')->nullable();
            $table->string('new_address')->after('last_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('name_en');
            $table->dropColumn('last_address');
            $table->dropColumn('new_address');
        });
    }
};
