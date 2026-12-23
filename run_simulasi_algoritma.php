<?php

require __DIR__ . '/vendor/autoload.php';

use App\Services\PenjadwalanReservasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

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
$jadwal = collect([
    (object) ['id' => 1, 'jam_mulai' => '09:30:00', 'jam_selesai' => '10:30:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 2, 'jam_mulai' => '11:00:00', 'jam_selesai' => '12:30:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 3, 'jam_mulai' => '14:00:00', 'jam_selesai' => '15:00:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 4, 'jam_mulai' => '15:30:00', 'jam_selesai' => '16:30:00', 'status' => 'Dibatalkan'],
]);

$svc = new SimulasiPenjadwalan($jadwal);

echo "=== 1. SIMULASI FUNGSIONAL & PERBAIKAN 5 BUG ===\n";
$s1a = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:15'), $svc->keMenit('11:15'));
echo "SIM-01A (10:15-11:15, domino ke R2): status={$s1a['status']}, overlap={$s1a['overlap_maks']}m\n";

$s1b = $svc->cekKetersediaan($besok, 1, $svc->keMenit('10:15'), $svc->keMenit('10:45'));
echo "SIM-01B (10:15-10:45, geser): status={$s1b['status']}, wait={$s1b['wait_minutes']}m, efektif={$s1b['jam_mulai_efektif']}-{$s1b['jam_selesai_efektif']}\n";

$sAwal = $svc->cekKetersediaan($besok, 1, $svc->keMenit('09:10'), $svc->keMenit('09:40'));
echo "Bug(b) Irisan sisi awal (09:10-09:40 vs R1 09:30): status={$sAwal['status']}, overlap={$sAwal['overlap_maks']}m\n";

// Layanan pendek 10m masuk tengah R2 (11:10-11:20) -> tunggu sampai 12:30 = 80m > 15m -> bentrok
$sPendek = $svc->cekKetersediaan($besok, 1, $svc->keMenit('11:10'), $svc->keMenit('11:20'));
echo "Bug(c) Layanan pendek 10m di tengah R2 (11:10-11:20): status={$sPendek['status']}, overlap={$sPendek['overlap_maks']}m\n";

// Tunggu berantai (R5 15:30-15:40, R6 15:42-15:52; req 15:30-16:00 -> geser 15:40 -> geser 15:52 -> tunggu 22m > 15m)
$svcBerantai = new SimulasiPenjadwalan(collect([
    (object) ['id' => 5, 'jam_mulai' => '15:30:00', 'jam_selesai' => '15:40:00', 'status' => 'Dikonfirmasi'],
    (object) ['id' => 6, 'jam_mulai' => '15:42:00', 'jam_selesai' => '15:52:00', 'status' => 'Dikonfirmasi'],
]));
$sBerantai = $svcBerantai->cekKetersediaan($besok, 1, $svc->keMenit('15:30'), $svc->keMenit('16:00'));
echo "Bug(d) Tunggu berantai (15:30-16:00): status={$sBerantai['status']}, total_tunggu={$sBerantai['overlap_maks']}m\n";

// Bug(a) Efek domino melewati 17:00
$svcTutup = new SimulasiPenjadwalan(collect([
    (object) ['id' => 7, 'jam_mulai' => '15:50:00', 'jam_selesai' => '16:05:00', 'status' => 'Dikonfirmasi'],
]));
$sTutup = $svcTutup->cekKetersediaan($besok, 1, $svc->keMenit('15:55'), $svc->keMenit('16:55'));
echo "Bug(a) Domino lewat 17:00 (15:55-16:55 -> 16:05-17:05): status={$sTutup['status']}\n";

$sim03 = $svc->cariSlot($besok, 1, 60, $svc->keMenit('11:30'));
echo "SIM-03 (60m target 11:30, batas=3): " . implode(', ', array_map(fn ($s) => "{$s['jam_mulai']}-{$s['jam_selesai']}", $sim03)) . "\n";

echo "\n=== 2. PEMBANDING UTILITAS TERAPIS (480 MENIT OPERASIONAL) ===\n";
$terisiAwal = 210; // R1(60) + R2(90) + R3(60)
$permintaanBentrok = [
    ['target' => '11:30', 'durasi' => 60],
    ['target' => '14:15', 'durasi' => 60],
    ['target' => '09:45', 'durasi' => 60],
];
echo sprintf("Tanpa rekomendasi: terisi=%d/480 mnt (%.2f%%), waktu_luang=%d mnt\n", $terisiAwal, ($terisiAwal/480)*100, 480-$terisiAwal);

$jadwalSim = clone $jadwal;
$terisiDenganRek = $terisiAwal;
foreach ($permintaanBentrok as $idx => $req) {
    $simSvc = new SimulasiPenjadwalan($jadwalSim);
    $slots = $simSvc->cariSlot($besok, 1, $req['durasi'], $simSvc->keMenit($req['target']));
    if (! empty($slots)) {
        $ambil = $slots[0];
        $jadwalSim->push((object) [
            'id' => 100 + $idx,
            'jam_mulai' => $ambil['jam_mulai'] . ':00',
            'jam_selesai' => $ambil['jam_selesai'] . ':00',
            'status' => 'Dikonfirmasi',
        ]);
        $terisiDenganRek += $req['durasi'];
        echo "  Rekomendasi diterima #" . ($idx+1) . " (target {$req['target']}): {$ambil['jam_mulai']}-{$ambil['jam_selesai']}\n";
    }
}
echo sprintf("Dengan rekomendasi: terisi=%d/480 mnt (%.2f%%), waktu_luang=%d mnt\n", $terisiDenganRek, ($terisiDenganRek/480)*100, 480-$terisiDenganRek);
