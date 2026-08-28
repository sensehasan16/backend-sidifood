<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ganti menjadi Schema::create untuk membuat tabel dari nol
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Membuat kolom food_id dan langsung menghubungkannya ke tabel 'foods'
            $table->foreignId('food_id')->constrained('food')->onDelete('cascade');
            
            // Membuat gabungan user_id dan food_id menjadi unik (tidak bisa duplikat)
            $table->unique(['user_id', 'food_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Ganti menjadi dropIfExists untuk menghapus tabel jika di-rollback
        Schema::dropIfExists('favorites');
    }
};