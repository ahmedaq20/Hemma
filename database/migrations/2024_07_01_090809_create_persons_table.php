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
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->integer('id_number')->unique();
            $table->string('f_name');
            $table->string('s_name');
            $table->string('g_name');
            $table->string('l_name');
            $table->integer('wife_id_number')->nullable();
            $table->integer('family_number');
            $table->string('address')->nullable();
            $table->string('phone')->nullable()->unique();
            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();
            $table->string('class')->nullable();
            $table->enum('social_status', ['married', 'unmarried', 'divorced', 'widow'])->nullable();
            $table->enum('status', ['approved', 'not-approved'])->default('not-approved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persons');
    }
};
