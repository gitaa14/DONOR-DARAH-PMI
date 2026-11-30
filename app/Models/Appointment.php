<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'donor_id',
        'lokasi',
        'tanggal',
        'jam',
        'status',
        'permintaan_khusus',
        'checked_in_at',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'checked_in_at' => 'datetime',
        // jam disimpan sebagai time string (H:i:s), biarkan string agar mudah di-parse di view
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function physicalExam(): HasOne
    {
        return $this->hasOne(PhysicalExam::class);
    }
}
