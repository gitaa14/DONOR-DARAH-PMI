<?php

// Semua pengaturan sederhana aplikasi ada di sini, tinggal ubah.
return [

    // Pilihan lokasi donor di formulir
    'lokasi' => [
        'UDD PMI Kota (Pusat)',
        'UDD PMI Provinsi',
        'PMI Cabang Kabupaten',
        'Mobile Unit / Donor di Tempat',
    ],

    // Pilihan jam kedatangan
    'jam' => ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00'],

    // Maksimal pendaftar untuk 1 lokasi + 1 tanggal + 1 jam
    'kuota_per_slot' => 10,

    // Jarak minimal antar donor (hari)
    'interval_hari' => 60,

    // Batas umur pendonor (tahun)
    'umur_min' => 17,
    'umur_max' => 65,
];
