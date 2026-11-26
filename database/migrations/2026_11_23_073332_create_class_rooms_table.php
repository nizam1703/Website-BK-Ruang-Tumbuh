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
        Schema::create('class_rooms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('konselor_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('module_id')->nullable()->constrained('modules')->nullOnDelete();
        $table->string('nama_kelas');
        $table->string('kode_kelas', 12)->unique();
        $table->text('pertanyaan_pemantik')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_rooms');
    }
};
