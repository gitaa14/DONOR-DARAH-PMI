<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physical_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('tekanan_darah_sistolik', 5, 1)->nullable();
            $table->decimal('tekanan_darah_diastolik', 5, 1)->nullable();
            $table->decimal('kadar_hb', 4, 1)->nullable(); // g/dL
            $table->integer('berat_badan')->nullable(); // kg
            $table->integer('denyut_nadi')->nullable();
            $table->decimal('suhu_tubuh', 4, 1)->nullable();
            $table->boolean('lolos_pemeriksaan')->default(false);
            $table->text('catatan')->nullable();
            $table->string('petugas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physical_exams');
    }
};
