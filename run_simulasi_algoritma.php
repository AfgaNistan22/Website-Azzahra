<?php

require __DIR__ . '/vendor/autoload.php';

use App\Services\PenjadwalanReservasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

// Subclass ringan untuk simulasi deterministik tanpa koneksi DB langsung
class SimulasiPenjadwalan extends PenjadwalanReservasi
{
    public Collection $jadwalMock;
    public Carbon $waktuMock;

    public function __construct(Collection $jadwalMock, ?Carbon $waktuMock = null)
    {
        $this->jadwalMock = $jadwalMock;
        $this->waktuMock = $waktuMock ?? Carbon::create(2026, 12, 18, 8, 0, 0, self::ZONA_WAKTU);
    }

    public function sekarang(): Carbon
    {
        return $this->waktuMock->copy();
    }

    public function reservasiTerapis(string $tanggal, int $pegawaiId, ?int $excludeId = null): Collection
    {
        return $this->jadwalMock
            ->filter(fn ($r) => $r->status !== 'Dibatalkan')
            ->sortBy('jam_mulai')
            ->values();
    }
}

$besok = '2026-12-19';
$hariIni = '2026-12-18';
$kemarin = '2026-12-17';

$jadwal = collect([
    (object) ['id' => 1, 'jam_mulai' => '09:30:00', 'jam_selesai' => '10:30:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 2, 'jam_mulai' => '11:00:00', 'jam_selesai' => '12:30:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 3, 'jam_mulai' => '14:00:00', 'jam_selesai' => '15:00:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 4, 'jam_mulai' => '15:30:00', 'jam_selesai' => '16:30:00', 'status' => 'Dibatalkan'],
]);

$svc = new SimulasiPenjadwalan($jadwal);

echo "=== 1. SIMULASI FUNGSIONAL (SIM-01 s.d. SIM-04) ===\n";
$sim01a = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:15'), $svc->keMenit('11:15'));
echo "SIM-01A (10:15-11:15, 60m, efek domino R1->R2): status={$sim01a['status']}, overlap_maks={$sim01a['overlap_maks']}m\n";

$sim01b = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:15'), $svc->keMenit('10:45'));
echo "SIM-01B (10:15-10:45, 30m, celah 10:30-11:00): status={$sim01b['status']}, wait={$sim01b['wait_minutes']}m\n";

$sim02 = $svc->cekKetersediaan($besok, 1, $svc->keMenit('11:30'), $svc->keMenit('12:30'));
echo "SIM-02  (11:30-12:30, 60m, bentrok R2): status={$sim02['status']}, overlap_maks={$sim02['overlap_maks']}m\n";

$sim03 = $svc->cariSlot($besok, 1, 60, $svc->keMenit('11:30'));
echo "SIM-03  (cariSlot 60m target 11:30, batas=3, overlap=0): "
    . implode(', ', array_map(fn ($s) => "{$s['jam_mulai']}-{$s['jam_selesai']}", $sim03)) . "\n";

$sim04 = $svc->cekKetersediaan($besok, 1, $svc->keMenit('15:30'), $svc->keMenit('16:30'));
echo "SIM-04  (15:30-16:30, R4 Dibatalkan): status={$sim04['status']}, overlap_maks={$sim04['overlap_maks']}m\n";

echo "\n=== 2. UJI BATAS (BOUNDARY VALUE ANALYSIS) ===\n";
echo "08:59-09:59: " . ($svc->validasiWaktu($besok, $svc->keMenit('08:59'), $svc->keMenit('09:59')) ?? 'VALID') . "\n";
echo "09:00-10:00: " . ($svc->validasiWaktu($besok, $svc->keMenit('09:00'), $svc->keMenit('10:00')) ?? 'VALID') . "\n";
echo "16:00-17:00: " . ($svc->validasiWaktu($besok, $svc->keMenit('16:00'), $svc->keMenit('17:00')) ?? 'VALID') . "\n";
echo "16:01-17:01: " . ($svc->validasiWaktu($besok, $svc->keMenit('16:01'), $svc->keMenit('17:01')) ?? 'VALID') . "\n";
echo "Tanggal lalu: " . ($svc->validasiWaktu($kemarin, 600, 660) ?? 'VALID') . "\n";
echo "Jam lewat hari ini (07:59 saat 08:00): " . ($svc->validasiWaktu($hariIni, $svc->keMenit('07:59'), $svc->keMenit('08:59')) ?? 'VALID') . "\n";
echo "Durasi <= 0 (10:00-10:00): " . ($svc->validasiWaktu($besok, 600, 600) ?? 'VALID') . "\n";

try {
    $svc->keMenit('25:99');
    echo "Format invalid (25:99): GAGAL DETEKSI\n";
} catch (\InvalidArgumentException $e) {
    echo "Format invalid (25:99): DITOLAK ({$e->getMessage()})\n";
}

$b15 = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:15'), $svc->keMenit('10:45'));
$b16 = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:14'), $svc->keMenit('10:44'));
$short = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:20'), $svc->keMenit('10:35')); // 15m layanan pendek
echo "Batas 15m (10:15-10:45): status={$b15['status']}, wait={$b15['wait_minutes']}m\n";
echo "Batas 16m (10:14-10:44): status={$b16['status']}, overlap={$b16['overlap_maks']}m\n";
echo "Layanan pendek 15m (10:20-10:35): status={$short['status']}, wait={$short['wait_minutes']}m\n";

echo "\n=== 3. BENCHMARK ALGORITMA MURNI (RATA-RATA 1000 ITERASI) ===\n";
foreach ([5, 10, 20, 50, 100] as $n) {
    $list = collect();
    for ($i = 0; $i < $n; $i++) {
        $start = 540 + ($i % 16) * 30;
        $list->push((object) [
            'id' => $i + 1,
            'jam_mulai' => $svc->keJam($start) . ':00',
            'jam_selesai' => $svc->keJam($start + 25) . ':00',
            'status' => 'Dikonfirmasi',
        ]);
    }
    $benchSvc = new SimulasiPenjadwalan($list);
    $iter = 1000;
    $t0 = microtime(true);
    for ($k = 0; $k < $iter; $k++) {
        $benchSvc->cekKetersediaan($besok, 1, 600, 660);
        $benchSvc->cariSlot($besok, 1, 60, 600);
    }
    $elapsedMs = ((microtime(true) - $t0) / $iter) * 1000;
    echo sprintf("N=%3d reservasi -> %.4f ms/request\n", $n, $elapsedMs);
}
