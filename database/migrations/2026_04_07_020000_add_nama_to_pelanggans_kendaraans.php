<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            if (!Schema::hasColumn('pelanggans', 'nama')) {
                $table->string('nama')->nullable()->after('id');
            }
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            if (!Schema::hasColumn('kendaraans', 'nama')) {
                $table->string('nama')->nullable()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            if (Schema::hasColumn('pelanggans', 'nama')) {
                $table->dropColumn('nama');
            }
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            if (Schema::hasColumn('kendaraans', 'nama')) {
                $table->dropColumn('nama');
            }
        });
    }
};
