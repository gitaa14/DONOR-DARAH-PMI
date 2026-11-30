<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('blood_request_id')->nullable()->constrained()->onDelete('set null');
            $table->date('tanggal_donor');
            $table->string('lokasi');
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O']);
            $table->enum('rhesus', ['+', '-']);
            $table->integer('volume_ml')->default(350); // biasanya 350-450ml
            $table->string('ditujukan_untuk')->nullable(); // pasien / RS tertentu
            $table->string('rumah_sakit_tujuan')->nullable();
            $table->enum('hasil_uji_saring', ['belum', 'non_reaktif', 'reaktif'])->default('belum');
            $table->enum('status', ['collected', 'processed', 'distributed', 'discarded'])->default('collected');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_histories');
    }
};
