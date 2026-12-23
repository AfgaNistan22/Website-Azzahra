<?php

namespace App\Services;

use App\Models\Perawatan;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Aturan penjadwalan reservasi yang dipakai bersama oleh pengecekan jadwal
 * (pratinjau di form) dan penyimpanan reservasi.
 *
 * Mengapa dipisah:
 * - Pratinjau dan penyimpanan memakai SATU aturan, jadi hasil "tersedia" di
 *   form tidak lagi bisa berbeda dengan keputusan saat reservasi disimpan.
 * - Semua perhitungan waktu memakai menit sejak tengah malam (integer).
 *   Cara lama memakai Carbon::createFromFormat('H:i', ...) tanpa tanda "!",
 *   yang mengisi detik dengan detik saat ini. Akibatnya overlap bisa meleset
 *   sekitar satu menit di batas toleransi 15 menit.
 */
class PenjadwalanReservasi
{
    /** Overlap sampai sejumlah menit ini masih diterima (pelanggan menunggu). */
    public const TOLERANSI_BENTROK = 15;

    public const JAM_BUKA  = '09:00';
    public const JAM_TUTUP = '17:00';

    /** Jarak antar kandidat slot alternatif. */
    public const LANGKAH_SLOT = 15;

    /** Jumlah maksimal satu jenis perawatan dalam satu reservasi. */
    public const MAKS_JUMLAH = 10;

    /** Zona waktu salon. */
    public const ZONA_WAKTU = 'Asia/Jakarta';


    /* =====================================================
     * WAKTU
     * ===================================================== */

    public function sekarang(): Carbon
    {
        return Carbon::now(self::ZONA_WAKTU);
    }

    /** Memvalidasi format jam HH:MM atau HH:MM:SS. */
    public function validasiFormatJam(string $jam): bool
    {
        return (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', trim($jam));
    }

    /** "09:30" atau "09:30:00" menjadi 570. */
    public function keMenit(string $jam): int
    {
        if (! $this->validasiFormatJam($jam)) {
            throw new \InvalidArgumentException("Format jam tidak valid: {$jam}. Gunakan format HH:MM.");
        }

        $bagian = explode(':', substr(trim($jam), 0, 5));

        return ((int) $bagian[0]) * 60 + (int) ($bagian[1] ?? 0);
    }

    /** 570 menjadi "09:30". */
    public function keJam(int $menit): string
    {
        return sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
    }


    /* =====================================================
     * PERAWATAN
     * ===================================================== */

    /**
     * Mengubah input perawatan_ids[ID] = jumlah menjadi ringkasan
     * (ID, data pivot, total durasi, total harga).
     *
     * Mengembalikan null bila kosong, ada ID yang tidak ditemukan,
     * atau total durasinya tidak valid.
     */
    public function ringkasPerawatan(array $input, array $panjangRambut = []): ?array
    {
        $jumlahPerId = [];

        foreach ($input as $id => $nilai) {
            $id = (int) $id;

            if ($id <= 0) {
                continue;
            }

            $jumlahPerId[$id] = max(1, min((int) $nilai, self::MAKS_JUMLAH));
        }

        if (empty($jumlahPerId)) {
            return null;
        }

        $perawatan = Perawatan::whereIn('id', array_keys($jumlahPerId))
            ->get()
            ->keyBy('id');

        if ($perawatan->count() !== count($jumlahPerId)) {
            return null;
        }

        $pivot  = [];
        $durasi = 0;
        $harga  = 0;

        foreach ($jumlahPerId as $id => $jumlah) {
            $item = $perawatan->get($id);

            $durasiItem = (int) $item->durasi;
            $hargaInfo  = $item->hargaUntukPanjang($panjangRambut[$id] ?? null);
            $hargaItem  = $hargaInfo['harga'];

            $durasi += $durasiItem * $jumlah;
            $harga  += $hargaItem * $jumlah;

            // Snapshot harga, durasi, dan panjang rambut saat reservasi dibuat
            $pivot[$id] = [
                'jumlah'         => $jumlah,
                'harga'          => $hargaItem,
                'durasi'         => $durasiItem,
                'panjang_rambut' => $hargaInfo['panjang'],
            ];
        }

        if ($durasi <= 0) {
            return null;
        }

        return [
            'ids'    => array_keys($pivot),
            'pivot'  => $pivot,
            'durasi' => $durasi,
            'harga'  => $harga,
        ];
    }


    /* =====================================================
     * VALIDASI WAKTU
     * ===================================================== */

    /**
     * Memeriksa tanggal dan jam terhadap jam operasional dan waktu sekarang.
     * Mengembalikan pesan galat, atau null bila semuanya wajar.
     */
    public function validasiWaktu(string $tanggal, int $mulai, int $selesai): ?string
    {
        $sekarang = $this->sekarang();
        $hariIni  = $sekarang->toDateString();

        if ($tanggal < $hariIni) {
            return 'Tanggal reservasi tidak boleh sebelum hari ini.';
        }

        if ($selesai <= $mulai) {
            return 'Jam selesai harus lebih besar dari jam mulai.';
        }

        if ($mulai < $this->keMenit(self::JAM_BUKA)) {
            return 'Jam mulai paling awal ' . self::JAM_BUKA . ' WIB.';
        }

        if ($selesai > $this->keMenit(self::JAM_TUTUP)) {
            return 'Perawatan selesai pukul ' . $this->keJam($selesai)
                . ', melewati jam operasional (' . self::JAM_BUKA
                . ' sampai ' . self::JAM_TUTUP . ' WIB).';
        }

        if ($tanggal === $hariIni && $mulai <= ($sekarang->hour * 60 + $sekarang->minute)) {
            return 'Waktu yang Anda pilih sudah lewat. Silakan pilih jam yang lebih siang atau pilih tanggal besok.';
        }

        return null;
    }


    /* =====================================================
     * KETERSEDIAAN
     * ===================================================== */

    /** Reservasi aktif (bukan Dibatalkan) milik seorang terapis pada satu tanggal. */
    public function reservasiTerapis(string $tanggal, int $pegawaiId, ?int $excludeId = null): Collection
    {
        return Reservasi::whereDate('tanggal', $tanggal)
            ->where('pegawai_id', $pegawaiId)
            ->where('status', '!=', 'Dibatalkan')
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->orderBy('jam_mulai')
            ->get(['id', 'jam_mulai', 'jam_selesai', 'status']);
    }

    /**
     * Aturan tunggal untuk pratinjau dan penyimpanan:
     *
     * - tersedia : tidak ada overlap sama sekali
     * - tunggu   : overlap terbesar masih <= TOLERANSI_BENTROK
     * - bentrok  : ada overlap > TOLERANSI_BENTROK
     *
     * Overlap dihitung per reservasi lain (bukan dijumlahkan), sama seperti
     * yang selalu dipakai saat penyimpanan.
     */
    public function cekKetersediaan(
        string $tanggal,
        int $pegawaiId,
        int $mulai,
        int $selesai,
        ?int $excludeId = null
    ): array {
        $tutup          = $this->keMenit(self::JAM_TUTUP);
        $durasi         = $selesai - $mulai;
        $mulaiEfektif   = $mulai;
        $selesaiEfektif = $selesai;
        $bentrok        = null;

        foreach ($this->reservasiTerapis($tanggal, $pegawaiId, $excludeId) as $item) {
            $awal  = $this->keMenit($item->jam_mulai);
            $akhir = $this->keMenit($item->jam_selesai);

            $overlap = max(0, min($selesaiEfektif, $akhir) - max($mulaiEfektif, $awal));

            if ($overlap === 0) {
                continue;
            }

            // (b) Tolak irisan sisi awal: tidak boleh menunda jadwal pelanggan sesudahnya
            if ($mulaiEfektif < $awal) {
                $bentrok = [
                    'id'          => $item->id,
                    'jam_mulai'   => $this->keJam($awal),
                    'jam_selesai' => $this->keJam($akhir),
                    'status'      => $item->status,
                    'overlap'     => $overlap,
                    'arah'        => 'sesudah',
                ];
                break;
            }

            // Efek domino: geser simulasi mulai ke akhir reservasi sebelumnya
            $mulaiEfektif   = $akhir;
            $selesaiEfektif = $mulaiEfektif + $durasi;

            // (c & d) Total tunggu berantai <= 15 menit & (a) selesaiEfektif <= JAM_TUTUP
            $totalTunggu = $mulaiEfektif - $mulai;
            if ($totalTunggu > self::TOLERANSI_BENTROK || $selesaiEfektif > $tutup) {
                $bentrok = [
                    'id'          => $item->id,
                    'jam_mulai'   => $this->keJam($awal),
                    'jam_selesai' => $this->keJam($akhir),
                    'status'      => $item->status,
                    'overlap'     => $totalTunggu,
                    'arah'        => 'sebelum',
                ];
                break;
            }
        }

        $totalTunggu = $mulaiEfektif - $mulai;

        if ($bentrok !== null) {
            $status = 'bentrok';
        } elseif ($totalTunggu > 0) {
            $status = 'tunggu';
        } else {
            $status = 'tersedia';
        }

        return [
            'status'                => $status,
            'wait_minutes'          => $status === 'tunggu' ? $totalTunggu : 0,
            'overlap_maks'          => $bentrok['overlap'] ?? $totalTunggu,
            'jam_mulai_efektif'     => $this->keJam($mulaiEfektif),
            'jam_selesai_efektif'   => $this->keJam($selesaiEfektif),
            'reservasi_berbenturan' => $bentrok,
        ];
    }


    /* =====================================================
     * REKOMENDASI SLOT
     * ===================================================== */

    /**
     * Slot yang benar-benar kosong (tanpa overlap) pada hari yang sama,
     * diurutkan dari yang paling dekat dengan jam yang diminta.
     * Slot yang sudah lewat hari ini tidak ikut disarankan.
     */
    public function cariSlot(
        string $tanggal,
        int $pegawaiId,
        int $durasi,
        int $targetMulai,
        ?int $excludeId = null,
        int $batas = 3
    ): array {
        $sekarang = $this->sekarang();
        $hariIni  = $sekarang->toDateString();

        if ($tanggal < $hariIni || $durasi <= 0) {
            return [];
        }

        $buka  = $this->keMenit(self::JAM_BUKA);
        $tutup = $this->keMenit(self::JAM_TUTUP);

        $terpakai = $this->reservasiTerapis($tanggal, $pegawaiId, $excludeId)
            ->map(fn ($r) => [$this->keMenit($r->jam_mulai), $this->keMenit($r->jam_selesai)])
            ->all();

        $paling_awal = $buka;
        if ($tanggal === $hariIni) {
            $paling_awal = max($buka, $sekarang->hour * 60 + $sekarang->minute + 1);
        }

        $kandidat = [];

        for ($m = $buka; $m + $durasi <= $tutup; $m += self::LANGKAH_SLOT) {
            if ($m < $paling_awal) {
                continue;
            }

            $selesai = $m + $durasi;
            $bentrok = false;

            foreach ($terpakai as [$awal, $akhir]) {
                if ($m < $akhir && $selesai > $awal) {
                    $bentrok = true;
                    break;
                }
            }

            if (!$bentrok) {
                $kandidat[] = ['mulai' => $m, 'jarak' => abs($m - $targetMulai)];
            }
        }

        usort($kandidat, fn ($a, $b) => [$a['jarak'], $a['mulai']] <=> [$b['jarak'], $b['mulai']]);

        return array_map(fn ($k) => [
            'tanggal'     => $tanggal,
            'jam_mulai'   => $this->keJam($k['mulai']),
            'jam_selesai' => $this->keJam($k['mulai'] + $durasi),
        ], array_slice($kandidat, 0, $batas));
    }
}