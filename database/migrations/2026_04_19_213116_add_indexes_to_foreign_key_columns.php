<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // message_recipients: indexes for finding messages by recipient and vice versa
        Schema::table('message_recipients', function (Blueprint $table) {
            $table->index('message_id');
            $table->index('recipient_id');
        });

        // students: indexes for filtering by school and room
        Schema::table('students', function (Blueprint $table) {
            $table->index('room_id');
            $table->index('school_id');
        });

        // orders: index for filtering by kitchen
        Schema::table('orders', function (Blueprint $table) {
            $table->index('kitchen_id');
        });

        // food_items: indexes for filtering by order and resource
        Schema::table('food_items', function (Blueprint $table) {
            $table->index('order_id');
            $table->index('resource_id');
        });

        // kitchen_resources: indexes for filtering by kitchen and resource
        Schema::table('kitchen_resources', function (Blueprint $table) {
            $table->index('kitchen_id');
            $table->index('resource_id');
        });
    }

    public function down(): void
    {
        Schema::table('message_recipients', function (Blueprint $table) {
            $table->dropIndex(['message_id']);
            $table->dropIndex(['recipient_id']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex(['room_id']);
            $table->dropIndex(['school_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['kitchen_id']);
        });

        Schema::table('food_items', function (Blueprint $table) {
            $table->dropIndex(['order_id']);
            $table->dropIndex(['resource_id']);
        });

        Schema::table('kitchen_resources', function (Blueprint $table) {
            $table->dropIndex(['kitchen_id']);
            $table->dropIndex(['resource_id']);
        });
    }
};
