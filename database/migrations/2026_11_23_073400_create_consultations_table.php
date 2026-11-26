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
        Schema::create('consultations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_session_id')->constrained()->onDelete('cascade');
        $table->foreignId('class_room_id')->constrained()->onDelete('cascade');
        $table->string('topik_singkat');
        $table->boolean('lampirkan_jurnal')->default(false);
        $table->string('jadwal_tatap_muka')->nullable();
        $table->enum('status', ['menunggu', 'dibalas', 'dijadwalkan', 'selesai'])->default('menunggu');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
