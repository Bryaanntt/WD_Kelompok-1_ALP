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
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('scope');
            $table->foreignId('category_id')->nullable()->constrained('emission_categories')->nullOnDelete();
            $table->string('priority', 20)->default('medium');
            $table->string('title');
            $table->text('description');
            $table->decimal('default_reduction_percent', 5, 2)->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['scope', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
