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
        Schema::create('m_anggaran', function (Blueprint $table) {
            $table->increments('id_anggaran');
            $table->string('kode_kegiatan', 50);
            $table->text('nama_kegiatan');
            $table->decimal('pagu_awal', 15, 2);
            $table->decimal('sisa_pagu', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_anggaran');
    }
};
