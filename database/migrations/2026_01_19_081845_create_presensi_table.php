<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('presensi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_karyawan', 10);
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->integer('confidence')->nullable();
            $table->enum('status', ['hadir', 'terlambat', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('kode_karyawan')
                  ->references('kode_karyawan')
                  ->on('karyawan')
                  ->onDelete('cascade');
            
            $table->unique(['kode_karyawan', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('presensi');
    }
};