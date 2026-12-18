<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();             // e.g. RH-2026-0001, shown to the sender
            $table->string('full_name', 120);
            $table->string('company', 160)->nullable();
            $table->string('email', 190)->index();
            $table->string('subject', 160);
            $table->string('business_area', 120)->nullable()->index();
            $table->text('message');
            $table->timestamp('consent_at');
            $table->string('privacy_version', 20);
            $table->string('status', 20)->default('new')->index(); // new | in_progress | closed | spam
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_hash', 64)->nullable();             // HMAC of IP, for abuse handling only
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('enquiry_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('note');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry_notes');
        Schema::dropIfExists('enquiries');
    }
};
