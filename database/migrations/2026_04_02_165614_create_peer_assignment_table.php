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
        Schema::create('peer_assignment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode_penilaian')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('peer_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['periode_id', 'guru_id', 'peer_id'], 'unique_peer_assignment');
            $table->index('periode_id');
            $table->index('guru_id');
            $table->index('peer_id');
        });

        // Add check constraint using raw SQL (MySQL only)
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE peer_assignment ADD CONSTRAINT chk_not_self_review CHECK (guru_id != peer_id)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peer_assignment');
    }
};
