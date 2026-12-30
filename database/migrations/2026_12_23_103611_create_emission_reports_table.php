<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel header laporan emisi per periode.
     */
    public function up(): void
    {
        Schema::create('emission_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('period_code', 30);
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->string('status', 20)->default('draft');
            $table->decimal('scope1_total', 14, 4)->default(0);
            $table->decimal('scope2_total', 14, 4)->default(0);
            $table->decimal('scope3_total', 14, 4)->default(0);
            $table->decimal('total_co2e', 14, 4)->default(0);
            $table->decimal('intensity_per_fte', 14, 4)->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'period_code']);
            $table->index(['company_id', 'status']);
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel emission_reports.
     */
    public function down(): void
    {
        Schema::dropIfExists('emission_reports');
    }
};
