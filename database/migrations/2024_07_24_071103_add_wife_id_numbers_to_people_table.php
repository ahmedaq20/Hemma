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
        Schema::table('people', function (Blueprint $table) {
            $table->string('wife_id_number2')->after('wife_id_number')->nullable();
            $table->string('wife_id_number3')->after('wife_id_number2')->nullable();
            $table->string('wife_id_number4')->after('wife_id_number3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['wife_id_number2', 'wife_id_number3', 'wife_id_number4']);
        });
    }
};
