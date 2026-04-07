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
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->string('id_pelanggan', 10);
            $table->string('id_jenis', 10);
            $table->date('tgl_pinjam');
            $table->date('tgl_kembali');
            $table->date('tgl_kembali_real')->nullable();
            $table->integer('total_bayar');
            $table->integer('denda')->default(0);
            $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam');
            $table->timestamps();

            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggans');
            $table->foreign('id_jenis')->references('id_jenis')->on('kendaraans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
