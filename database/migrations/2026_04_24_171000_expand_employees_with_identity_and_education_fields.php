<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('id_number')->nullable()->after('id');
            $table->string('first_name')->nullable()->after('name');
            $table->string('second_name')->nullable()->after('first_name');
            $table->string('third_name')->nullable()->after('second_name');
            $table->string('last_name')->nullable()->after('third_name');
            $table->string('scientific_degree')->nullable()->after('job_title');
            $table->string('previous_school')->nullable()->after('scientific_degree');
            $table->string('old_housing_address')->nullable()->after('previous_school');
            $table->string('new_housing_address')->nullable()->after('old_housing_address');
            $table->boolean('is_sgaza_matched')->default(false)->after('new_housing_address');
            $table->timestamp('sgaza_synced_at')->nullable()->after('is_sgaza_matched');

            $table->unique('id_number');
            $table->index('scientific_degree');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['id_number']);
            $table->dropIndex(['scientific_degree']);
            $table->dropColumn([
                'id_number',
                'first_name',
                'second_name',
                'third_name',
                'last_name',
                'scientific_degree',
                'previous_school',
                'old_housing_address',
                'new_housing_address',
                'is_sgaza_matched',
                'sgaza_synced_at',
            ]);
        });
    }
};

