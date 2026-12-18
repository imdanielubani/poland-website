<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('title');
            $table->string('category', 80)->index();               // recruitment category
            $table->string('employment_type', 40)->nullable();     // full-time | part-time | contract
            $table->string('work_mode', 40)->nullable();           // on-site | hybrid | remote (no location published)
            $table->string('summary', 400);
            $table->longText('body');                              // Markdown
            $table->string('status', 20)->default('draft')->index(); // draft | published | closed
            $table->timestamp('published_at')->nullable();
            $table->date('closes_on')->nullable();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('vacancy_id')->nullable()->constrained()->nullOnDelete(); // null = speculative
            $table->string('category', 80)->nullable();
            $table->string('full_name', 120);
            $table->string('email', 190)->index();
            $table->string('phone', 40)->nullable();
            $table->text('message')->nullable();
            $table->string('cv_path');                             // private disk, generated name
            $table->string('cv_original_name', 190);
            $table->string('cv_mime', 100);
            $table->unsignedInteger('cv_size');
            $table->timestamp('consent_at');
            $table->boolean('future_recruitment_consent')->default(false);
            $table->string('status', 20)->default('received')->index(); // received | reviewing | shortlisted | declined | withdrawn
            $table->text('internal_notes')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('vacancies');
    }
};
