<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel cv_profiles: menyimpan data utama CV pengguna.
     * Primary key menggunakan 'cp' (sesuai aturan penamaan project).
     */
    public function up(): void
    {
        Schema::create('cv_profiles', function (Blueprint $table) {
            // Primary key (cp = convention project, menggantikan pk)
            $table->id('cp');

            // Foreign key ke tabel users
            $table->foreignId('user_cp')->constrained('users')->onDelete('cascade');

            // Data diri
            $table->string('full_name');
            $table->string('job_title')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin')->nullable();
            $table->text('address')->nullable();

            // Foto profil (path file)
            $table->string('photo')->nullable();

            // Ringkasan / profil diri
            $table->text('summary')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Rollback: drop tabel cv_profiles.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_profiles');
    }
};
