<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel cv_skills: menyimpan daftar keahlian pengguna.
     * Primary key: cp (sesuai aturan penamaan project).
     * Foreign key: cv_profile_cp → cv_profiles.cp
     */
    public function up(): void
    {
        Schema::create('cv_skills', function (Blueprint $table) {
            // Primary key (cp)
            $table->id('cp');

            // Foreign key ke cv_profiles
            $table->unsignedBigInteger('cv_profile_cp');
            $table->foreign('cv_profile_cp')->references('cp')->on('cv_profiles')->onDelete('cascade');

            // Data skill
            $table->string('skill_name');           // Nama skill
            $table->enum('level', [                 // Tingkat kemahiran
                'Beginner',
                'Intermediate',
                'Advanced',
                'Expert'
            ])->default('Intermediate');

            $table->timestamps();
        });
    }

    /**
     * Rollback: drop tabel cv_skills.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_skills');
    }
};
