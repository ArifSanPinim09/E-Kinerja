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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('sekolah_id')->nullable()->after('id')->constrained('sekolah')->onDelete('restrict');
            $table->enum('role', ['super_admin', 'admin_sekolah', 'atasan', 'guru'])->after('password');
            $table->string('nip', 20)->nullable()->unique()->after('role');
            $table->string('mata_pelajaran', 100)->nullable()->after('nip');

            $table->index('sekolah_id');
            $table->index('role');
            $table->index('email');
            $table->index('nip');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sekolah_id']);
            $table->dropIndex(['sekolah_id']);
            $table->dropIndex(['role']);
            $table->dropIndex(['email']);
            $table->dropIndex(['nip']);
            $table->dropColumn(['sekolah_id', 'role', 'nip', 'mata_pelajaran']);
        });
    }
};
