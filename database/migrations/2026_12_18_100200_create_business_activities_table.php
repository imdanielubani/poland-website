<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_activities', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name');
            $table->string('short', 500);
            $table->json('pkd_codes');
            $table->string('status', 20)->default('registered'); // principal | registered
            $table->string('image', 120)->nullable();
            $table->json('content')->nullable();                 // hero, intro, scope, approach, context, considerations, faq, cta
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_activities');
    }
};
