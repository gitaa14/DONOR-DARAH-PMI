<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_screenings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained()->onDelete('cascade');
            
            // Riwayat penyakit kronis & menular
            $table->boolean('hipertensi')->default(false);
            $table->boolean('diabetes')->default(false);
            $table->boolean('riwayat_stroke')->default(false);
            $table->boolean('penyakit_jantung')->default(false);
            $table->boolean('hepatitis')->default(false);
            $table->boolean('hiv_aids')->default(false);
            $table->boolean('asma')->default(false);
            $table->boolean('epilepsi')->default(false);
            $table->boolean('tbc')->default(false);
            $table->boolean('malaria')->default(false);
            $table->boolean('kanker')->default(false);
            $table->boolean('penyakit_ginjal')->default(false);
            $table->boolean('kelainan_darah')->default(false);
            $table->text('penyakit_lainnya')->nullable();
            
            // Riwayat tindakan medis (tanpa tanggal)
            $table->boolean('pernah_operasi')->default(false);
            $table->text('detail_operasi')->nullable();
            $table->boolean('riwayat_kecelakaan')->default(false);
            $table->boolean('pernah_transfusi')->default(false);
            
            // Status kesehatan terkini
            $table->boolean('sedang_obat')->default(false);
            $table->text('obat_yang_dikonsumsi')->nullable();
            $table->boolean('sedang_hamil')->default(false);
            $table->boolean('sedang_menstruasi')->default(false);
            $table->boolean('pernah_donor_sebelumnya')->default(false);
            $table->text('keterangan_donor_sebelumnya')->nullable();
            
            $table->boolean('lolos_skrining')->default(false);
            $table->text('catatan_skrining')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_screenings');
    }
};
