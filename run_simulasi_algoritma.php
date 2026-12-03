<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\PenjadwalanReservasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Kelas simulasi untuk menguji fungsionalitas deteksi bentrok (cekKetersediaan)
 * dan algoritma greedy nearest-slot search (cariSlot) tanpa mengubah database produksi.
 */
class SimulasiPenjadwalan extends PenjadwalanReservasi
{
    private array $jadwalSimulasi;

    public function __construct(array $jadwalSimulasi)
    {
        $this->jadwalSimulasi = $jadwalSimulasi;
    }

    public function reservasiTerapis(string $tanggal, int $pegawaiId, ?int $excludeId = null): Collection
    {
        return collect($this->jadwalSimulasi)
            ->filter(fn ($r) => ($r->status ?? 'Dikonfirmasi') !== 'Dibatalkan')
            ->values();
    }
}

$besok = Carbon::tomorrow(PenjadwalanReservasi::ZONA_WAKTU)->toDateString();

// Data simulasi jadwal terapis terisi pada satu hari operasional (09:00 - 17:00 WIB)
$jadwalTerisi = [
    (object) ['id' => 1, 'jam_mulai' => '09:30', 'jam_selesai' => '10:30', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 2, 'jam_mulai' => '11:00', 'jam_selesai' => '12:30', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 3, 'jam_mulai' => '14:00', 'jam_selesai' => '15:00', 'status' => 'Menunggu Konfirmasi'],
    (object) ['id' => 4, 'jam_mulai' => '15:30', 'jam_selesai' => '16:30', 'status' => 'Dibatalkan'],
];

$service = new SimulasiPenjadwalan($jadwalTerisi);

$hasilUji = [];

// SIM-01: Deteksi Bentrok Parsial & Toleransi (10:15 - 11:15)
$sim1 = $service->cekKetersediaan($besok, 1, $service->keMenit('10:15'), $service->keMenit('11:15'));
$pass1 = ($sim1['status'] === 'tunggu' && $sim1['wait_minutes'] === 15);
$hasilUji[] = ['SIM-01', 'Deteksi Bentrok Parsial & Toleransi (10:15-11:15)', "status={$sim1['status']}, wait={$sim1['wait_minutes']}m", $pass1];

// SIM-02: Deteksi Bentrok Keras (11:30 - 12:30)
$sim2 = $service->cekKetersediaan($besok, 1, $service->keMenit('11:30'), $service->keMenit('12:30'));
$pass2 = ($sim2['status'] === 'bentrok' && $sim2['overlap_maks'] === 60);
$hasilUji[] = ['SIM-02', 'Deteksi Bentrok Keras (11:30-12:30)', "status={$sim2['status']}, overlap={$sim2['overlap_maks']}m", $pass2];

// SIM-03: Greedy Nearest-Slot Search (durasi 60m, target 11:30)
$sim3 = $service->cariSlot($besok, 1, 60, $service->keMenit('11:30'), null, 3);
$slotsStr = implode(', ', array_map(fn ($s) => "{$s['jam_mulai']}-{$s['jam_selesai']}", $sim3));
$expectedSlots = ['12:30', '12:45', '13:00'];
$actualStarts = array_column($sim3, 'jam_mulai');
$pass3 = ($actualStarts === $expectedSlots);
$hasilUji[] = ['SIM-03', 'Greedy Nearest-Slot Search (target 11:30, durasi 60m)', "rekomendasi=[{$slotsStr}]", $pass3];

// SIM-04: Abaikan Reservasi Berstatus Dibatalkan (15:30 - 16:30)
$sim4 = $service->cekKetersediaan($besok, 1, $service->keMenit('15:30'), $service->keMenit('16:30'));
$pass4 = ($sim4['status'] === 'tersedia' && $sim4['overlap_maks'] === 0);
$hasilUji[] = ['SIM-04', 'Abaikan Reservasi Dibatalkan (15:30-16:30)', "status={$sim4['status']}, overlap={$sim4['overlap_maks']}m", $pass4];

echo "=== HASIL SIMULASI PENGUJIAN FUNGSIONAL ALGORITMA ===\n";
$totalPass = 0;
foreach ($hasilUji as [$id, $nama, $output, $pass]) {
    $label = $pass ? 'PASS' : 'FAIL';
    if ($pass) {
        $totalPass++;
    }
    echo sprintf("[%s] %s | %s => %s\n", $label, $id, $nama, $output);
}
echo sprintf("Ringkasan: %d/%d skenario simulasi LULUS.\n", $totalPass, count($hasilUji));
