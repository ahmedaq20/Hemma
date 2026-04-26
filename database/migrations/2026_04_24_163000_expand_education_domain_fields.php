<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('name');
            $table->string('address')->nullable()->after('logo_path');
            $table->text('notes')->nullable()->after('address');
            $table->string('status')->default('active')->index()->after('notes');
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->string('type')->default('primary')->index()->after('school_id');
            $table->string('track')->nullable()->after('type');
            $table->text('notes')->nullable()->after('track');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('name_ar')->nullable()->after('id_number');
            $table->string('name_en')->nullable()->after('name_ar');
            $table->date('date_of_birth')->nullable()->after('name_en');
            $table->string('previous_school')->nullable()->after('date_of_birth');
            $table->string('phone')->nullable()->after('previous_school');
            $table->string('address')->nullable()->after('phone');
            $table->string('gender')->nullable()->after('address');
            $table->string('grade_level')->nullable()->index()->after('gender');
            $table->string('academic_track')->nullable()->after('grade_level');
            $table->boolean('is_sgaza_matched')->default(false)->after('academic_track');
            $table->timestamp('sgaza_synced_at')->nullable()->after('is_sgaza_matched');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'name_ar',
                'name_en',
                'date_of_birth',
                'previous_school',
                'phone',
                'address',
                'gender',
                'grade_level',
                'academic_track',
                'is_sgaza_matched',
                'sgaza_synced_at',
            ]);
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'track',
                'notes',
            ]);
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'logo_path',
                'address',
                'notes',
                'status',
            ]);
        });
    }
};

