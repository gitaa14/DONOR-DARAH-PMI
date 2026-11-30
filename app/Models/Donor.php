<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    protected $fillable = [
        'registration_code',
        'nama_lengkap',
        'nik',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_telepon',
        'email',
        'golongan_darah',
        'rhesus',
        'alamat',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function healthScreening(): HasOne
    {
        return $this->hasOne(HealthScreening::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function physicalExams(): HasMany
    {
        return $this->hasMany(PhysicalExam::class);
    }

    public function donationHistories(): HasMany
    {
        return $this->hasMany(DonationHistory::class);
    }

    public function getGolonganDarahLengkapAttribute(): string
    {
        return $this->golongan_darah . $this->rhesus;
    }

    public static function generateRegistrationCode(): string
    {
        do {
            $code = 'PMI-' . strtoupper(substr(uniqid(), -8));
        } while (self::where('registration_code', $code)->exists());

        return $code;
    }
}
