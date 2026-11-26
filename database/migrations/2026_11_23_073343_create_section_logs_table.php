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
        Schema::create('section_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_session_id')->constrained()->onDelete('cascade');
        $table->foreignId('module_section_id')->constrained()->onDelete('cascade');
        $table->unsignedInteger('view_count')->default(1);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_logs');
    }
};
