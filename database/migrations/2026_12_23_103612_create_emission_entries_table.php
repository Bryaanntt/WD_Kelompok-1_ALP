<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel detail entri aktivitas emisi.
     */
    public function up(): void
    {
        Schema::create('emission_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emission_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('emission_categories')->restrictOnDelete();
            $table->foreignId('factor_id')->nullable()->constrained('emission_factors')->nullOnDelete();
            $table->unsignedTinyInteger('scope');
            $table->string('title');
            $table->string('data_quality', 20)->default('measured');
            $table->decimal('quantity', 16, 4)->default(0);
            $table->string('unit', 50);
            $table->decimal('emission_factor_used', 14, 8)->default(0);
            $table->string('factor_source')->nullable();
            $table->decimal('co2e_ton', 14, 4)->default(0);
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->boolean('is_not_applicable')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'scope']);
            $table->index(['emission_report_id', 'category_id']);
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel emission_entries.
     */
    public function down(): void
    {
        Schema::dropIfExists('emission_entries');
    }
};
