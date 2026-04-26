<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexExists(string $table, string $column): bool
    {
        $result = \Illuminate\Support\Facades\DB::select(
            "SHOW INDEX FROM `{$table}` WHERE Column_name = ? AND Seq_in_index = 1",
            [$column]
        );
        return count($result) > 0;
    }

    public function up(): void
    {
        // message_recipients: indexes for finding messages by recipient and vice versa
        Schema::table('message_recipients', function (Blueprint $table) {
            if (!$this->indexExists('message_recipients', 'message_id'))   $table->index('message_id');
            if (!$this->indexExists('message_recipients', 'recipient_id')) $table->index('recipient_id');
        });

        // students: indexes for filtering by school and room (may already exist from performance migration)
        Schema::table('students', function (Blueprint $table) {
            if (!$this->indexExists('students', 'room_id'))   $table->index('room_id');
            if (!$this->indexExists('students', 'school_id')) $table->index('school_id');
        });

        // orders: index for filtering by kitchen
        Schema::table('orders', function (Blueprint $table) {
            if (!$this->indexExists('orders', 'kitchen_id')) $table->index('kitchen_id');
        });

        // food_items: indexes for filtering by order and resource
        Schema::table('food_items', function (Blueprint $table) {
            if (!$this->indexExists('food_items', 'order_id'))    $table->index('order_id');
            if (!$this->indexExists('food_items', 'resource_id')) $table->index('resource_id');
        });

        // kitchen_resources: indexes for filtering by kitchen and resource
        Schema::table('kitchen_resources', function (Blueprint $table) {
            if (!$this->indexExists('kitchen_resources', 'kitchen_id'))  $table->index('kitchen_id');
            if (!$this->indexExists('kitchen_resources', 'resource_id')) $table->index('resource_id');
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
