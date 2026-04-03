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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_penilaian')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('penilai_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis_penilaian', ['diri', 'atasan', 'sejawat']);
            $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['periode_id', 'guru_id', 'penilai_id', 'jenis_penilaian'], 'unique_penilaian');
            $table->index('periode_id');
            $table->index('guru_id');
            $table->index('penilai_id');
            $table->index('jenis_penilaian');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
