<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel users untuk menyimpan akun PIC perusahaan.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->timestamp('agree_terms_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel users saat rollback migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
