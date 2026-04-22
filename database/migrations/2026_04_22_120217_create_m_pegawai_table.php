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
        Schema::create('m_pegawai', function (Blueprint $table) {
            $table->increments('id_idp');
            $table->string('nip', 20)->nullable();
            $table->string('nama', 100);
            $table->string('jabatan', 100);
            $table->string('golongan', 10);
            $table->integer('total_dinas')->default(0);
            $table->decimal('total_biaya_terserap', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_pegawai');
    }
};
