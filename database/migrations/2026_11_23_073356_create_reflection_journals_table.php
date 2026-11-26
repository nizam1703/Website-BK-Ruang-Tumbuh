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
        Schema::create('reflection_journals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_session_id')->constrained()->onDelete('cascade');
        $table->text('sudah_dipahami');
        $table->text('masih_sulit');
        $table->text('langkah_berikutnya');
        $table->boolean('is_shared_to_counselor')->default(false);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reflection_journals');
    }
};
