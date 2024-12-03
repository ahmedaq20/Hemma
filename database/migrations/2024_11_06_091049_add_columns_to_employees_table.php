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
        Schema::table('employees', function (Blueprint $table) {
            $table->enum('degree', ['diploma', 'bachelor', 'master', 'phd'])->after('school_id');
            $table->string('last_address')->after('old_school')->nullable();
            $table->string('new_address')->after('last_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('degree');
            $table->dropColumn('last_address');
            $table->dropColumn('new_address');
        });
    }
};
