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
        if (! Schema::hasTable('jurusan')) {
            Schema::create('jurusan', function (Blueprint $table) {
                $table->id();
                $table->string('kode_jurusan', 10)->unique();
                $table->string('nama_jurusan', 100);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('mahasiswa', 'jurusan_id')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->foreignId('jurusan_id')->nullable()->constrained('jurusan')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('mahasiswa', 'jurusan_id')) {
            Schema::table('mahasiswa', function (Blueprint $table) {
                $table->dropConstrainedForeignId('jurusan_id');
            });
        }
    }
};
