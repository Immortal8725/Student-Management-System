<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_rooms', function (Blueprint $table) {
            $table->id();
            // --- ADD THESE LINES BELOW ---
            $table->string('name'); 
            $table->integer('level');
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            // -----------------------------
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_rooms');
    }
};