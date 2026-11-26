<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('schools')) {
            Schema::create('schools', function (Blueprint $table) {
                $table->id();
                $table->string('nama_sekolah', 150);
                $table->string('kode_sekolah', 20)->unique();
                $table->string('npsn', 20)->nullable();
                $table->text('alamat')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'school_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('school_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('schools')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasTable('class_rooms')) {
            Schema::table('class_rooms', function (Blueprint $table) {
                if (!Schema::hasColumn('class_rooms', 'school_id')) {
                    $table->foreignId('school_id')
                        ->nullable()
                        ->after('konselor_id')
                        ->constrained('schools')
                        ->nullOnDelete();
                }

                if (!Schema::hasColumn('class_rooms', 'pin_akses')) {
                    $table->string('pin_akses', 6)
                        ->nullable()
                        ->after('kode_kelas');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('class_rooms')) {
            Schema::table('class_rooms', function (Blueprint $table) {
                if (Schema::hasColumn('class_rooms', 'pin_akses')) {
                    $table->dropColumn('pin_akses');
                }
                if (Schema::hasColumn('class_rooms', 'school_id')) {
                    $table->dropConstrainedForeignId('school_id');
                }
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'school_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('school_id');
            });
        }

        Schema::dropIfExists('schools');
    }
};