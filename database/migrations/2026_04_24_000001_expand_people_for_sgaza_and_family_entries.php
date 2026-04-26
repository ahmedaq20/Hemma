<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table->string('second_name')->nullable()->after('first_name');
            $table->string('third_name')->nullable()->after('second_name');
            $table->string('mother_name')->nullable()->after('last_name');
            $table->string('gender')->nullable()->after('mother_name');
            $table->string('marital_status')->nullable()->after('gender');
            $table->string('displacement_place')->nullable()->after('marital_status');
            $table->unsignedBigInteger('origin_gov_id')->nullable()->after('displacement_place');
            $table->string('origin_gov_name')->nullable()->after('origin_gov_id');
            $table->unsignedBigInteger('origin_reg_id')->nullable()->after('origin_gov_name');
            $table->string('origin_reg_name')->nullable()->after('origin_reg_id');
            $table->date('date_of_birth')->nullable()->after('origin_reg_name');
            $table->boolean('is_sgaza_matched')->default(false)->after('date_of_birth');
            $table->timestamp('sgaza_synced_at')->nullable()->after('is_sgaza_matched');
        });

        Schema::table('family_members', function (Blueprint $table) {
            $table->foreignId('beneficiary_id')->nullable()->after('family_id')->constrained('people')->cascadeOnDelete();
            $table->foreignId('person_id')->nullable()->change();
            $table->string('id_number')->nullable()->after('beneficiary_id');
            $table->string('first_name')->nullable()->after('id_number');
            $table->string('second_name')->nullable()->after('first_name');
            $table->string('third_name')->nullable()->after('second_name');
            $table->string('last_name')->nullable()->after('third_name');
            $table->string('mother_name')->nullable()->after('last_name');
            $table->string('gender')->nullable()->after('mother_name');
            $table->string('marital_status')->nullable()->after('gender');
            $table->string('health_status')->nullable()->after('marital_status');
            $table->string('damage_type')->nullable()->after('health_status');
            $table->string('origin_gov_name')->nullable()->after('damage_type');
            $table->string('origin_reg_name')->nullable()->after('origin_gov_name');
            $table->boolean('is_sgaza_matched')->default(false)->after('origin_reg_name');
            $table->timestamp('sgaza_synced_at')->nullable()->after('is_sgaza_matched');
        });
    }

    public function down(): void
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropConstrainedForeignId('beneficiary_id');
            $table->dropColumn([
                'id_number',
                'first_name',
                'second_name',
                'third_name',
                'last_name',
                'mother_name',
                'gender',
                'marital_status',
                'health_status',
                'damage_type',
                'origin_gov_name',
                'origin_reg_name',
                'is_sgaza_matched',
                'sgaza_synced_at',
            ]);
        });

        Schema::table('people', function (Blueprint $table) {
            $table->dropColumn([
                'second_name',
                'third_name',
                'mother_name',
                'gender',
                'marital_status',
                'displacement_place',
                'origin_gov_id',
                'origin_gov_name',
                'origin_reg_id',
                'origin_reg_name',
                'date_of_birth',
                'is_sgaza_matched',
                'sgaza_synced_at',
            ]);
        });
    }
};
