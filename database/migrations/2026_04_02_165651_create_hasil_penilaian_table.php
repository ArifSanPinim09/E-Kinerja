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
        Schema::create('hasil_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_penilaian')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->decimal('nilai_diri', 5, 2);
            $table->decimal('nilai_atasan', 5, 2);
            $table->decimal('nilai_sejawat', 5, 2);
            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->timestamps();

            $table->unique(['periode_id', 'guru_id'], 'unique_hasil');
            $table->index('periode_id');
            $table->index('guru_id');
            $table->index('status');
        });

        // Add computed column nilai_akhir using raw SQL
        DB::statement('ALTER TABLE hasil_penilaian ADD COLUMN nilai_akhir DECIMAL(5,2) GENERATED ALWAYS AS ((nilai_diri * 0.20) + (nilai_atasan * 0.50) + (nilai_sejawat * 0.30)) STORED');
        DB::statement('CREATE INDEX idx_nilai_akhir ON hasil_penilaian(nilai_akhir)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_penilaian');
    }
};
