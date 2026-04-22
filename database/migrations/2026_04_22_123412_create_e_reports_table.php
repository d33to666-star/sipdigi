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
        Schema::create('e_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_sppd');
            $table->string('file');
            $table->timestamps();

            $table->foreign('id_sppd')->references('id_sppd')->on('t_sppd');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_reports');
    }
};
