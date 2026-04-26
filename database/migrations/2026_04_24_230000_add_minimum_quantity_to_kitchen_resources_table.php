<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kitchen_resources', function (Blueprint $table) {
            $table->decimal('minimum_quantity', 12, 2)
                ->default(0)
                ->after('quantity');
            $table->index(['kitchen_id', 'resource_id', 'minimum_quantity'], 'kitchen_resources_minimum_quantity_idx');
        });
    }

    public function down(): void
    {
        Schema::table('kitchen_resources', function (Blueprint $table) {
            $table->dropIndex('kitchen_resources_minimum_quantity_idx');
            $table->dropColumn('minimum_quantity');
        });
    }
};
