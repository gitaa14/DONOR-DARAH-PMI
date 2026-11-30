<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->string('kode_request')->unique();
            $table->string('nama_pemohon');
            $table->string('institusi')->nullable(); // rumah sakit
            $table->string('no_telepon');
            $table->string('email')->nullable();
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O']);
            $table->enum('rhesus', ['+', '-'])->default('+');
            $table->integer('jumlah_kantong')->default(1);
            $table->enum('tingkat_urgensi', ['normal', 'urgent', 'emergency'])->default('normal');
            $table->string('nama_pasien')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('rumah_sakit_tujuan')->nullable();
            $table->enum('status', ['open', 'partially_fulfilled', 'fulfilled', 'cancelled'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
