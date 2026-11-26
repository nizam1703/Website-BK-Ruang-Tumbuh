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
        Schema::create('student_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('class_room_id')->constrained()->onDelete('cascade');
        $table->string('session_token', 64)->unique();
        $table->string('nama_panggilan', 50);
        $table->timestamp('consent_given_at');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_sessions');
    }
};
