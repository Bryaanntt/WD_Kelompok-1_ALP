<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel master faktor emisi resmi.
     */
    public function up(): void
    {
        Schema::create('emission_factors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('emission_categories')->cascadeOnDelete();
            $table->unsignedTinyInteger('scope');
            $table->string('sub_category');
            $table->string('name');
            $table->string('region')->nullable();
            $table->string('unit', 50);
            $table->decimal('factor_tco2e', 14, 8);
            $table->string('source');
            $table->string('version', 20)->default('1');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['scope', 'is_active']);
            $table->index(['category_id', 'region']);
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel emission_factors.
     */
    public function down(): void
    {
        Schema::dropIfExists('emission_factors');
    }
};
