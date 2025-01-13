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
        Schema::table('rooms', function (Blueprint $table) {
            $table->enum('type', ['primary', 'middle', 'secondary'])
                ->after('number_of_students')->nullable();
            $table->string('branch')->after('type')->nullable();
            $table->string('name')->after('id')->nullable();
            $table->string('note')->after('name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('name');
            $table->dropColumn('note');
            $table->dropColumn('branch');
        });
    }
};
