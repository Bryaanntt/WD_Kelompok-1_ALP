<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel profil perusahaan.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('company_name')->nullable();
            $table->string('industry_sector')->nullable();
            $table->string('nib', 13)->nullable();
            $table->string('environmental_doc', 20)->nullable();
            $table->string('province')->nullable();
            $table->string('grid_region')->default('Grid Jamali');
            $table->string('industrial_area')->nullable();
            $table->unsignedInteger('active_facilities')->nullable();
            $table->decimal('annual_capacity_ton', 15, 2)->nullable();
            $table->unsignedInteger('employee_count')->nullable();
            $table->boolean('profile_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel companies.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
