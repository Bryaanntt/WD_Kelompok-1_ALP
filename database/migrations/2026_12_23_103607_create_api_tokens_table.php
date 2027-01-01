<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel api_tokens untuk menyimpan token login (auth_key) khusus akses API.
     */
    public function up(): void
    {
        Schema::create('api_tokens', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users, kalau akun dihapus tokennya ikut terhapus
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Token disimpan dalam bentuk hash SHA-256 supaya lebih aman di database
            $table->string('token', 64)->unique();
            $table->boolean('remember_me')->default(false);
            $table->timestamp('expires_at');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'expires_at']);
        });
    }

    /**
     * Menghapus tabel api_tokens saat rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_tokens');
    }
};
