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
        Schema::create('detail_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penilaian_id')->constrained('penilaian')->onDelete('cascade');
            $table->foreignId('kpi_id')->constrained('kpi')->onDelete('restrict');
            $table->decimal('nilai', 5, 2);
            $table->timestamps();

            $table->unique(['penilaian_id', 'kpi_id'], 'unique_detail');
            $table->index('penilaian_id');
            $table->index('kpi_id');
        });

        // Add check constraint using raw SQL (MySQL only)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE detail_penilaian ADD CONSTRAINT chk_nilai CHECK (nilai >= 0 AND nilai <= 100)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penilaian');
    }
};
