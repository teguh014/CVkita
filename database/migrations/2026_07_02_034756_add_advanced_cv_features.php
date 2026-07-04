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
        // Add new columns to cv_profiles
        Schema::table('cv_profiles', function (Blueprint $table) {
            $table->string('theme_color')->nullable()->default('#4f46e5');
            $table->boolean('is_public')->default(false);
            $table->string('username')->unique()->nullable();
        });

        // Create cv_projects table
        Schema::create('cv_projects', function (Blueprint $table) {
            $table->id('cp');
            $table->unsignedBigInteger('cv_profile_cp');
            $table->foreign('cv_profile_cp')->references('cp')->on('cv_profiles')->onDelete('cascade');
            $table->string('project_name');
            $table->text('description')->nullable();
            $table->string('url')->nullable();
            $table->timestamps();
        });

        // Create cv_certifications table
        Schema::create('cv_certifications', function (Blueprint $table) {
            $table->id('cp');
            $table->unsignedBigInteger('cv_profile_cp');
            $table->foreign('cv_profile_cp')->references('cp')->on('cv_profiles')->onDelete('cascade');
            $table->string('name');
            $table->string('issuer')->nullable();
            $table->string('year', 4)->nullable();
            $table->timestamps();
        });

        // Create cv_languages table
        Schema::create('cv_languages', function (Blueprint $table) {
            $table->id('cp');
            $table->unsignedBigInteger('cv_profile_cp');
            $table->foreign('cv_profile_cp')->references('cp')->on('cv_profiles')->onDelete('cascade');
            $table->string('language');
            $table->string('level')->nullable(); // Basic, Conversational, Fluent, Native
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_languages');
        Schema::dropIfExists('cv_certifications');
        Schema::dropIfExists('cv_projects');
        
        Schema::table('cv_profiles', function (Blueprint $table) {
            $table->dropColumn(['theme_color', 'is_public', 'username']);
        });
    }
};
