<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('periode_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sekolah_id')->constrained('sekolah')->onDelete('restrict');
            $table->string('nama_periode', 255);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('tahun_ajaran', 20);
            $table->enum('status', ['aktif', 'nonaktif'])->default('nonaktif');
            $table->timestamps();

            $table->index('sekolah_id');
            $table->index('status');
        });

        // Add check constraint using raw SQL (MySQL only)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE periode_penilaian ADD CONSTRAINT chk_tanggal CHECK (tanggal_selesai > tanggal_mulai)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_penilaian');
    }
};
