<?php

namespace App\Console\Commands;

use App\Models\Reservasi;
use App\Services\NotifikasiService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class KirimPengingatJadwal extends Command
{
    protected $signature = 'booking:kirim-pengingat';

    protected $description = 'Mengirim pengingat WhatsApp harian ke pelanggan dan ringkasan agenda hari ini ke Admin';

    public function handle(NotifikasiService $notifikasi): int
    {
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->toDateString();

        try {
            $reservasiHariIni = Reservasi::with(['pelanggan.user', 'pegawai', 'perawatans'])
                ->whereDate('tanggal', $today)
                ->whereIn('status', ['Menunggu', 'Dikonfirmasi'])
                ->orderBy('jam_mulai')
                ->get();

            if ($reservasiHariIni->isEmpty()) {
                $this->info('Tidak ada jadwal reservasi aktif untuk hari ini.');
                return self::SUCCESS;
            }

            $barisAdmin = [];

            foreach ($reservasiHariIni as $res) {
                $notifikasi->notifikasiPengingatJadwal($res);

                $jam = substr((string) $res->jam_mulai, 0, 5);
                $nama = $res->pelanggan->nama ?? 'Pelanggan';
                $terapis = $res->pegawai->nama ?? '-';
                $barisAdmin[] = "- {$jam} | *{$res->kode_reservasi}* | {$nama} (Terapis: {$terapis}, {$res->status})";
            }

            $notifikasi->notifikasiRingkasanHarianAdmin(
                $reservasiHariIni->count(),
                implode("\n", $barisAdmin)
            );

            $this->info("Pengingat berhasil diproses untuk {$reservasiHariIni->count()} reservasi hari ini.");
            return self::SUCCESS;

        } catch (Throwable $e) {
            Log::error('KirimPengingatJadwal Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            $this->error('Gagal mengirim pengingat jadwal: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
