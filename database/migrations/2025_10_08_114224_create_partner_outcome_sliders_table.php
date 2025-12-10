<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partner_outcome_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('company')->nullable();
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->string('country')->nullable();
            $table->string('image')->nullable();
            $table->string('line1')->nullable();
            $table->string('line1_percent')->nullable();
            $table->string('line2')->nullable();
            $table->string('line2_percent')->nullable();
            $table->foreignId('testimonial_id')->nullable()->constrained('testimonials')->onDelete('set null');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_outcome_sliders');
    }
};
