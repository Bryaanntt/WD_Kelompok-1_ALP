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
        Schema::create('company_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('baseline_year');
            $table->unsignedSmallInteger('target_year');
            $table->decimal('baseline_co2e', 14, 4);
            $table->decimal('target_reduction_percent', 5, 2);
            $table->decimal('target_co2e', 14, 4);
            $table->timestamps();

            $table->unique(['company_id', 'target_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_targets');
    }
};
