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
        Schema::create('class_polls', function (Blueprint $table) {
        $table->id();
        $table->foreignId('class_room_id')->constrained()->onDelete('cascade');
        $table->foreignId('student_session_id')->constrained()->onDelete('cascade');
        $table->string('pilihan_polling');
        $table->text('pendapat_teks')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_polls');
    }
};
