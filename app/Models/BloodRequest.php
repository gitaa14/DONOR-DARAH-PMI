<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodRequest extends Model
{
    protected $fillable = [
        'kode_request',
        'nama_pemohon',
        'institusi',
        'no_telepon',
        'email',
        'golongan_darah',
        'rhesus',
        'jumlah_kantong',
        'tingkat_urgensi',
        'nama_pasien',
        'keterangan',
        'rumah_sakit_tujuan',
        'status',
    ];

    public function donationHistories(): HasMany
    {
        return $this->hasMany(DonationHistory::class);
    }

    public static function generateKodeRequest(): string
    {
        do {
            $code = 'REQ-' . strtoupper(substr(uniqid(), -8));
        } while (self::where('kode_request', $code)->exists());

        return $code;
    }

    public function getGolonganDarahLengkapAttribute(): string
    {
        return $this->golongan_darah . $this->rhesus;
    }
}
