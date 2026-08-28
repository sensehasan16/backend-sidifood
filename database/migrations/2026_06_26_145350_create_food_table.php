<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // buah, sayur, lauk, minuman, dll
            $table->string('image')->nullable();
            $table->boolean('is_healthy')->default(true);
            // Nutrisi per 100g / per sajian
            $table->float('calories')->default(0);
            $table->float('carbohydrate')->default(0);
            $table->float('protein')->default(0);
            $table->float('fat')->default(0);
            $table->float('fiber')->default(0);
            $table->float('sugar')->default(0);
            $table->float('sodium')->default(0);
            $table->string('vitamins')->nullable(); // "A, C, K"
            $table->string('minerals')->nullable(); // "Kalium, Magnesium"
            $table->text('notes')->nullable();      // catatan khusus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food');
    }
};