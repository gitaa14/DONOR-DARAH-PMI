<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthScreening extends Model
{
    protected $fillable = [
        'donor_id',
        'hipertensi', 'diabetes', 'riwayat_stroke', 'penyakit_jantung',
        'hepatitis', 'hiv_aids', 'asma', 'epilepsi', 'tbc', 'malaria',
        'kanker', 'penyakit_ginjal', 'kelainan_darah', 'penyakit_lainnya',
        'pernah_operasi', 'detail_operasi', 'riwayat_kecelakaan', 'pernah_transfusi',
        'sedang_obat', 'obat_yang_dikonsumsi', 'sedang_hamil', 'sedang_menstruasi',
        'pernah_donor_sebelumnya', 'keterangan_donor_sebelumnya',
        'lolos_skrining', 'catatan_skrining',
    ];

    protected $casts = [
        'hipertensi' => 'boolean', 'diabetes' => 'boolean', 'riwayat_stroke' => 'boolean',
        'penyakit_jantung' => 'boolean', 'hepatitis' => 'boolean', 'hiv_aids' => 'boolean',
        'asma' => 'boolean', 'epilepsi' => 'boolean', 'tbc' => 'boolean', 'malaria' => 'boolean',
        'kanker' => 'boolean', 'penyakit_ginjal' => 'boolean', 'kelainan_darah' => 'boolean',
        'pernah_operasi' => 'boolean', 'riwayat_kecelakaan' => 'boolean', 'pernah_transfusi' => 'boolean',
        'sedang_obat' => 'boolean', 'sedang_hamil' => 'boolean', 'sedang_menstruasi' => 'boolean',
        'pernah_donor_sebelumnya' => 'boolean', 'lolos_skrining' => 'boolean',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function evaluateEligibility(): bool
    {
        if ($this->hiv_aids || $this->hepatitis) return false;
        if ($this->kanker || $this->kelainan_darah) return false;
        if ($this->penyakit_jantung || $this->riwayat_stroke) return false;
        if ($this->tbc || $this->malaria) return false;
        if ($this->epilepsi) return false;
        if ($this->penyakit_ginjal) return false;
        if ($this->sedang_hamil) return false;
        return true;
    }

    public static function diseaseLabels(): array
    {
        return [
            'hipertensi' => 'Hipertensi (Darah Tinggi)',
            'diabetes' => 'Diabetes Melitus',
            'riwayat_stroke' => 'Riwayat Stroke',
            'penyakit_jantung' => 'Penyakit Jantung',
            'hepatitis' => 'Hepatitis (B/C)',
            'hiv_aids' => 'HIV/AIDS',
            'asma' => 'Asma / Penyakit Paru',
            'epilepsi' => 'Epilepsi / Kejang',
            'tbc' => 'TBC (Tuberkulosis)',
            'malaria' => 'Malaria',
            'kanker' => 'Kanker / Tumor Ganas',
            'penyakit_ginjal' => 'Penyakit Ginjal',
            'kelainan_darah' => 'Kelainan Darah (Thalassemia, Hemofilia, dll)',
        ];
    }
}
