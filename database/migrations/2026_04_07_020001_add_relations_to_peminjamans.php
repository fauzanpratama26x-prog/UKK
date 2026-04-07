<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjamans', 'pelanggan_id')) {
                $table->foreignId('pelanggan_id')->nullable()->after('id')->constrained('pelanggans')->nullOnDelete();
            }
            if (!Schema::hasColumn('peminjamans', 'kendaraan_id')) {
                $table->foreignId('kendaraan_id')->nullable()->after('pelanggan_id')->constrained('kendaraans')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            if (Schema::hasColumn('peminjamans', 'kendaraan_id')) {
                $table->dropForeign(['kendaraan_id']);
                $table->dropColumn('kendaraan_id');
            }
            if (Schema::hasColumn('peminjamans', 'pelanggan_id')) {
                $table->dropForeign(['pelanggan_id']);
                $table->dropColumn('pelanggan_id');
            }
        });
    }
};
