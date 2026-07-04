<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel cv_educations: menyimpan riwayat pendidikan.
     * Primary key: cp (sesuai aturan penamaan project).
     * Foreign key: cv_profile_cp → cv_profiles.cp
     */
    public function up(): void
    {
        Schema::create('cv_educations', function (Blueprint $table) {
            // Primary key (cp)
            $table->id('cp');

            // Foreign key ke cv_profiles
            $table->unsignedBigInteger('cv_profile_cp');
            $table->foreign('cv_profile_cp')->references('cp')->on('cv_profiles')->onDelete('cascade');

            // Data pendidikan
            $table->string('institution');          // Nama institusi/sekolah
            $table->string('degree')->nullable();   // Jenjang: S1, SMA, dll
            $table->string('field_of_study')->nullable(); // Jurusan/Program studi
            $table->string('start_year', 4)->nullable();  // Tahun mulai
            $table->string('end_year', 4)->nullable();    // Tahun selesai (null = sekarang)
            $table->text('description')->nullable(); // Deskripsi tambahan / prestasi

            $table->timestamps();
        });
    }

    /**
     * Rollback: drop tabel cv_educations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_educations');
    }
};
