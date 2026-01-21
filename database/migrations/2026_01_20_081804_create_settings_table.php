<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            [
                'key' => 'jam_masuk',
                'value' => '08:00',
                'label' => 'Jam Masuk',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'jam_pulang',
                'value' => '17:00',
                'label' => 'Jam Pulang',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'toleransi_terlambat',
                'value' => '15',
                'label' => 'Toleransi Terlambat (menit)',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};