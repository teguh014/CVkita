<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel cv_experiences: menyimpan riwayat pengalaman kerja.
     * Primary key: cp (sesuai aturan penamaan project).
     * Foreign key: cv_profile_cp → cv_profiles.cp
     */
    public function up(): void
    {
        Schema::create('cv_experiences', function (Blueprint $table) {
            // Primary key (cp)
            $table->id('cp');

            // Foreign key ke cv_profiles
            $table->unsignedBigInteger('cv_profile_cp');
            $table->foreign('cv_profile_cp')->references('cp')->on('cv_profiles')->onDelete('cascade');

            // Data pengalaman kerja
            $table->string('company');              // Nama perusahaan
            $table->string('position');             // Jabatan / Posisi
            $table->date('start_date');             // Tanggal mulai
            $table->date('end_date')->nullable();   // Tanggal selesai (null = saat ini)
            $table->boolean('is_current')->default(false); // Flag: masih bekerja di sini
            $table->text('description')->nullable(); // Deskripsi tugas / pencapaian

            $table->timestamps();
        });
    }

    /**
     * Rollback: drop tabel cv_experiences.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_experiences');
    }
};
