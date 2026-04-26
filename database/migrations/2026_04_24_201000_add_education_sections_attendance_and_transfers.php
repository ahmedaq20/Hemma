<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('capacity')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();

            $table->unique(['room_id', 'name']);
            $table->index(['room_id', 'status']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('room_section_id')->nullable()->after('room_id')->constrained('room_sections')->nullOnDelete();
            $table->index(['school_id', 'room_id', 'room_section_id'], 'students_school_room_section_index');
        });

        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('room_section_id')->nullable()->constrained('room_sections')->nullOnDelete();
            $table->date('attendance_date')->index();
            $table->string('status')->index();
            $table->string('notes', 500)->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'attendance_date']);
            $table->index(['school_id', 'room_id', 'room_section_id', 'attendance_date'], 'attendance_lookup_index');
        });

        Schema::create('student_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('from_school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->foreignId('from_room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('from_room_section_id')->nullable()->constrained('room_sections')->nullOnDelete();
            $table->foreignId('to_school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('to_room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('to_room_section_id')->nullable()->constrained('room_sections')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->timestamp('transferred_at')->index();
            $table->foreignId('transferred_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['student_id', 'transferred_at']);
            $table->index(['to_school_id', 'to_room_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_transfers');
        Schema::dropIfExists('student_attendances');

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_school_room_section_index');
            $table->dropConstrainedForeignId('room_section_id');
        });

        Schema::dropIfExists('room_sections');
    }
};

