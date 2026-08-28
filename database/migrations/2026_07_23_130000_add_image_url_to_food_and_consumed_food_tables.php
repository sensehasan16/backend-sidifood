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
        if (Schema::hasTable('food') && !Schema::hasColumn('food', 'image_url')) {
            Schema::table('food', function (Blueprint $table) {
                $table->string('image_url')->nullable()->after('image');
            });
        }

        if (Schema::hasTable('consumed_food') && !Schema::hasColumn('consumed_food', 'image_url')) {
            Schema::table('consumed_food', function (Blueprint $table) {
                $table->string('image_url')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('food') && Schema::hasColumn('food', 'image_url')) {
            Schema::table('food', function (Blueprint $table) {
                $table->dropColumn('image_url');
            });
        }

        if (Schema::hasTable('consumed_food') && Schema::hasColumn('consumed_food', 'image_url')) {
            Schema::table('consumed_food', function (Blueprint $table) {
                $table->dropColumn('image_url');
            });
        }
    }
};
