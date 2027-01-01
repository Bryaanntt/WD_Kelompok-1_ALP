<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel master 15 kategori emisi.
     */
    public function up(): void
    {
        Schema::create('emission_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('scope');
            $table->unsignedTinyInteger('step_order');
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('double_counting_note')->nullable();
            $table->timestamps();

            $table->unique(['scope', 'step_order']);
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel emission_categories.
     */
    public function down(): void
    {
        Schema::dropIfExists('emission_categories');
    }
};
