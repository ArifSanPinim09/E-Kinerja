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
        Schema::create('kpi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sekolah_id')->constrained('sekolah')->onDelete('restrict');
            $table->string('nama_kpi', 255);
            $table->text('deskripsi');
            $table->decimal('bobot', 5, 2);
            $table->timestamps();

            $table->index('sekolah_id');
        });

        // Add check constraint using raw SQL (MySQL only)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE kpi ADD CONSTRAINT chk_bobot CHECK (bobot >= 1 AND bobot <= 100)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi');
    }
};
