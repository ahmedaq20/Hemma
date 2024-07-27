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
            $table->string('phone2')->after('phone')->nullable();// Alternate phone number
            $table->integer('number_of_children_0_2')->after('family_number')->default(0);
            $table->integer('number_of_children_2_6')->after('number_of_children_0_2')->default(0);
            $table->integer('number_of_children_6_18')->after('number_of_children_2_6')->default(0);
            $table->integer('male_number')->after('number_of_children_6_18')->default(0);
            $table->integer('female_number')->after('male_number')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn(['number_of_children_0_2', 'number_of_children_2_6','number_of_children_6_18','male_number','female_number','phone2']);
        });
    }
};
