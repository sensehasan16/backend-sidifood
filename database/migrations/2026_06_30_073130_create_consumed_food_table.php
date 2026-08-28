<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumed_food', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('food_id')->nullable()->constrained()->onDelete('set null');
            // Snapshot data (kalau food dihapus, riwayat tetap ada)
            $table->string('name');
            $table->float('calories')->default(0);
            $table->float('carbohydrate')->default(0);
            $table->float('protein')->default(0);
            $table->float('fat')->default(0);
            $table->float('fiber')->default(0);
            $table->float('sugar')->default(0);
            $table->float('sodium')->default(0);
            $table->date('consumed_date'); // tanggal konsumsi (untuk grouping per hari)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumed_food');
    }
};