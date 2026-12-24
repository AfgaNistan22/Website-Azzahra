<?php

namespace Database\Seeders;

use App\Models\MetodePembayaran;
use Illuminate\Database\Seeder;

/**
 * Mengisi data metode pembayaran awal (tabel metode_pembayarans).
 * GANTI norek dan an dengan data asli salon.
 */
class MetodePembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['metode' => 'BSI',   'tipe' => 'Transfer', 'norek' => '7235350291',   'an' => 'Nur Aisyah Haifani', 'aktif' => true],
            ['metode' => 'GOPAY', 'tipe' => 'Transfer', 'norek' => '081226511910', 'an' => 'Nur Aisyah Haifani', 'aktif' => true],
            ['metode' => 'BNI',   'tipe' => 'Transfer', 'norek' => '1435958280',   'an' => 'Nur Aisyah Haifani', 'aktif' => true],
        ];

        MetodePembayaran::whereNotIn('metode', array_column($data, 'metode'))->delete();

        foreach ($data as $item) {
            MetodePembayaran::updateOrCreate(
                ['metode' => $item['metode']],
                $item
            );
        }

        $this->command?->info('Metode pembayaran berhasil dibuat.');
    }
}