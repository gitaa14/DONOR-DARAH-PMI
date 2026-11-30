<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhysicalExam extends Model
{
    protected $fillable = [
        'donor_id',
        'appointment_id',
        'tekanan_darah_sistolik',
        'tekanan_darah_diastolik',
        'kadar_hb',
        'berat_badan',
        'denyut_nadi',
        'suhu_tubuh',
        'lolos_pemeriksaan',
        'catatan',
        'petugas',
    ];

    protected $casts = [
        'lolos_pemeriksaan' => 'boolean',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Evaluasi kelayakan berdasarkan standar PMI umum
     * HB pria >= 13.0, wanita >= 12.5
     * Tekanan darah 90-160 / 60-100
     * BB >= 45 kg
     */
    public function evaluateEligibility(string $jenisKelamin): bool
    {
        $minHb = $jenisKelamin === 'L' ? 13.0 : 12.5;
        if ($this->kadar_hb < $minHb) {
            return false;
        }
        if ($this->berat_badan < 45) {
            return false;
        }
        if ($this->tekanan_darah_sistolik < 90 || $this->tekanan_darah_sistolik > 160) {
            return false;
        }
        if ($this->tekanan_darah_diastolik < 60 || $this->tekanan_darah_diastolik > 100) {
            return false;
        }
        return true;
    }
}
