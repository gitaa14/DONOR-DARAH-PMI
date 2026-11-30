<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationHistory extends Model
{
    protected $fillable = [
        'donor_id',
        'appointment_id',
        'blood_request_id',
        'tanggal_donor',
        'lokasi',
        'golongan_darah',
        'rhesus',
        'volume_ml',
        'ditujukan_untuk',
        'rumah_sakit_tujuan',
        'hasil_uji_saring',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_donor' => 'date',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }
}
