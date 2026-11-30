<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\DonationHistory;
use App\Models\Donor;
use App\Models\HealthScreening;
use App\Models\PhysicalExam;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pmi.test'],
            ['name' => 'Admin PMI', 'password' => 'admin123', 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'petugas@pmi.test'],
            ['name' => 'Petugas PMI', 'password' => 'petugas123', 'role' => 'petugas']
        );

        $this->seedCompletedDonors();
    }

    private function seedCompletedDonors(): void
    {
        $samples = [
            [
                'nama' => 'Budi Santoso', 'nik' => '3201010101900001', 'lahir' => '1990-01-15',
                'jk' => 'L', 'gol' => 'O', 'rhesus' => '+', 'telp' => '081234567890',
                'lokasi' => 'UDD PMI Kota (Pusat)', 'hb' => 14.2, 'bb' => 68, 'sistol' => 120, 'diastol' => 80,
                'hasil_uji' => 'non_reaktif', 'status_darah' => 'distributed',
                'rs' => 'RSUD Kota', 'pasien' => 'Pasien Operasi Bedah', 'volume' => 350,
            ],
            [
                'nama' => 'Siti Aminah', 'nik' => '3201010202950002', 'lahir' => '1995-02-20',
                'jk' => 'P', 'gol' => 'A', 'rhesus' => '+', 'telp' => '081298765432',
                'lokasi' => 'UDD PMI Kota (Pusat)', 'hb' => 13.1, 'bb' => 55, 'sistol' => 110, 'diastol' => 70,
                'hasil_uji' => 'non_reaktif', 'status_darah' => 'processed',
                'rs' => null, 'pasien' => null, 'volume' => 350,
            ],
            [
                'nama' => 'Andi Wijaya', 'nik' => '3201010303880003', 'lahir' => '1988-03-10',
                'jk' => 'L', 'gol' => 'B', 'rhesus' => '-', 'telp' => '081312345678',
                'lokasi' => 'Mobile Unit / Donor di Tempat', 'hb' => 15.0, 'bb' => 72, 'sistol' => 125, 'diastol' => 82,
                'hasil_uji' => 'non_reaktif', 'status_darah' => 'collected',
                'rs' => null, 'pasien' => null, 'volume' => 450,
            ],
            [
                'nama' => 'Rina Marlina', 'nik' => '3201010404920004', 'lahir' => '1992-04-05',
                'jk' => 'P', 'gol' => 'AB', 'rhesus' => '+', 'telp' => '081355512345',
                'lokasi' => 'UDD PMI Kota (Pusat)', 'hb' => 12.8, 'bb' => 52, 'sistol' => 115, 'diastol' => 75,
                'hasil_uji' => 'reaktif', 'status_darah' => 'discarded',
                'rs' => null, 'pasien' => null, 'volume' => 350,
            ],
        ];

        $jamConfig = config('donor.jam', ['09:00']);

        foreach ($samples as $i => $s) {
            $code = 'PMI-SEED' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);

            $donor = Donor::updateOrCreate(
                ['nik' => $s['nik']],
                [
                    'registration_code' => $code,
                    'nama_lengkap' => $s['nama'],
                    'tanggal_lahir' => $s['lahir'],
                    'jenis_kelamin' => $s['jk'],
                    'no_telepon' => $s['telp'],
                    'email' => Str::slug($s['nama']) . '@contoh.test',
                    'golongan_darah' => $s['gol'],
                    'rhesus' => $s['rhesus'],
                    'alamat' => 'Jl. Contoh No. ' . ($i + 1) . ', Kota',
                    'status' => 'donated',
                ]
            );

            HealthScreening::updateOrCreate(
                ['donor_id' => $donor->id],
                [
                    'hipertensi' => false, 'diabetes' => false, 'riwayat_stroke' => false,
                    'penyakit_jantung' => false, 'hepatitis' => false, 'hiv_aids' => false,
                    'asma' => false, 'epilepsi' => false, 'tbc' => false, 'malaria' => false,
                    'kanker' => false, 'penyakit_ginjal' => false, 'kelainan_darah' => false,
                    'penyakit_lainnya' => null,
                    'pernah_operasi' => false, 'pernah_transfusi' => false,
                    'sedang_obat' => false, 'sedang_hamil' => false, 'sedang_menstruasi' => false,
                    'pernah_donor_sebelumnya' => $i > 0,
                    'keterangan_donor_sebelumnya' => $i > 0 ? 'Pernah donor 1x di PMI sekitar 4 bulan lalu' : null,
                    'lolos_skrining' => true,
                    'catatan_skrining' => 'Lolos skrining awal (data contoh seeder).',
                ]
            );

            $tanggal = now()->subDays(7 + $i * 3)->toDateString();
            $jam = $jamConfig[array_rand($jamConfig)] ?? '09:00';

            $appt = Appointment::updateOrCreate(
                ['donor_id' => $donor->id],
                [
                    'lokasi' => $s['lokasi'],
                    'tanggal' => $tanggal,
                    'jam' => $jam,
                    'status' => 'completed',
                    'permintaan_khusus' => null,
                ]
            );

            PhysicalExam::updateOrCreate(
                ['donor_id' => $donor->id, 'appointment_id' => $appt->id],
                [
                    'tekanan_darah_sistolik' => $s['sistol'],
                    'tekanan_darah_diastolik' => $s['diastol'],
                    'kadar_hb' => $s['hb'],
                    'berat_badan' => $s['bb'],
                    'denyut_nadi' => 72,
                    'suhu_tubuh' => 36.6,
                    'lolos_pemeriksaan' => $s['hasil_uji'] !== 'reaktif',
                    'catatan' => 'Pemeriksaan fisik data contoh.',
                    'petugas' => 'Petugas PMI',
                ]
            );

            DonationHistory::updateOrCreate(
                ['donor_id' => $donor->id, 'appointment_id' => $appt->id],
                [
                    'tanggal_donor' => $tanggal,
                    'lokasi' => $s['lokasi'],
                    'golongan_darah' => $s['gol'],
                    'rhesus' => $s['rhesus'],
                    'volume_ml' => $s['volume'],
                    'ditujukan_untuk' => $s['pasien'],
                    'rumah_sakit_tujuan' => $s['rs'],
                    'hasil_uji_saring' => $s['hasil_uji'],
                    'status' => $s['status_darah'],
                    'catatan' => $s['hasil_uji'] === 'reaktif'
                        ? 'Hasil uji saring reaktif — darah dibuang (data contoh).'
                        : 'Hasil donor tersimpan (data contoh seeder).',
                ]
            );
        }
    }
}
