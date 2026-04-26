<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // People — common filter/sort columns
        if (Schema::hasTable('people') && Schema::hasColumn('people', 'is_sgaza_matched')) {
            Schema::table('people', function (Blueprint $table) {
                $table->index('is_sgaza_matched', 'people_sgaza_matched_idx');
                $table->index('created_at', 'people_created_at_idx');
            });
        }

        // Activity logs — the audit page sorts/filters heavily by these
        if (Schema::hasTable('activity_logs')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->index('user_id', 'activity_logs_user_id_idx');
                $table->index('action', 'activity_logs_action_idx');
                $table->index('created_at', 'activity_logs_created_at_idx');
            });
        }

        // Messages — inbox queries filter on sender + parent
        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->index('sender_id', 'messages_sender_id_idx');
                $table->index('parent_id', 'messages_parent_id_idx');
                $table->index('created_at', 'messages_created_at_idx');
            });
        }

        // Kitchen orders — status + delivered_at drive dashboard queries
        if (Schema::hasTable('kitchen_orders')) {
            Schema::table('kitchen_orders', function (Blueprint $table) {
                $table->index('status', 'kitchen_orders_status_idx');
                $table->index('delivered_at', 'kitchen_orders_delivered_at_idx');
            });
        }

        // Inventory logs — type + created_at used in monthly aggregations
        if (Schema::hasTable('inventory_logs')) {
            Schema::table('inventory_logs', function (Blueprint $table) {
                $table->index(['type', 'created_at'], 'inventory_logs_type_created_at_idx');
            });
        }

        // Student transfers — monthly count on transferred_at
        if (Schema::hasTable('student_transfers')) {
            Schema::table('student_transfers', function (Blueprint $table) {
                $table->index('transferred_at', 'student_transfers_transferred_at_idx');
            });
        }

        // Notifications — unread queries filter by user + read_at
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->index(['notifiable_id', 'read_at'], 'notifications_notifiable_read_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('people')) {
            Schema::table('people', function (Blueprint $table) {
                $table->dropIndex('people_sgaza_matched_idx');
                $table->dropIndex('people_created_at_idx');
            });
        }

        if (Schema::hasTable('activity_logs')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->dropIndex('activity_logs_user_id_idx');
                $table->dropIndex('activity_logs_action_idx');
                $table->dropIndex('activity_logs_created_at_idx');
            });
        }

        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->dropIndex('messages_sender_id_idx');
                $table->dropIndex('messages_parent_id_idx');
                $table->dropIndex('messages_created_at_idx');
            });
        }

        if (Schema::hasTable('kitchen_orders')) {
            Schema::table('kitchen_orders', function (Blueprint $table) {
                $table->dropIndex('kitchen_orders_status_idx');
                $table->dropIndex('kitchen_orders_delivered_at_idx');
            });
        }

        if (Schema::hasTable('inventory_logs')) {
            Schema::table('inventory_logs', function (Blueprint $table) {
                $table->dropIndex('inventory_logs_type_created_at_idx');
            });
        }

        if (Schema::hasTable('student_transfers')) {
            Schema::table('student_transfers', function (Blueprint $table) {
                $table->dropIndex('student_transfers_transferred_at_idx');
            });
        }

        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('notifications_notifiable_read_idx');
            });
        }
    }
};
