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
        Schema::create('t_sppd', function (Blueprint $table) {
            $table->increments('id_sppd');
            $table->string('no_st', 50);
            $table->unsignedInteger('id_pegawai');
            $table->text('maksud_tugas');
            $table->string('tempat_tujuan', 255);
            $table->date('tgl_pergi');
            $table->date('tgl_pulang');
            $table->integer('total_hari');
            $table->unsignedInteger('id_anggaran');
            $table->decimal('estimasi_biaya', 15, 2);
            $table->enum('status', ['Draft', 'Proses', 'Setuju', 'Selesai']);
            $table->timestamps();

            $table->foreign('id_pegawai')->references('id_idp')->on('m_pegawai');
            $table->foreign('id_anggaran')->references('id_anggaran')->on('m_anggaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_sppd');
    }
};
