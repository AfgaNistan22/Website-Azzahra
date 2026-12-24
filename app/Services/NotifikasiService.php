<?php

namespace App\Services;

use App\Models\Reservasi;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

/**
 * Layanan notifikasi terpusat untuk WhatsApp, SMS, dan Notifikasi Admin/CS Bot.
 *
 * - Mendukung pengiriman otomatis via API Gateway (Fonnte/Wablas untuk WA,
 *   HTTP Gateway untuk SMS) jika token/URL dikonfigurasi di .env.
 * - Selalu menyediakan fallback tautan langsung (wa.me & sms:) agar tetap
 *   berfungsi di lingkungan lokal maupun produksi tanpa gateway berbayar.
 */
class NotifikasiService
{
    /** Nomor WhatsApp default Admin / CS Bot Azzahra Salon & Spa */
    public const ADMIN_WA = '6282136438154';

    private function adminWa(): string
    {
        $configured = $this->formatWa((string) config('salon.whatsapp', self::ADMIN_WA));

        return $configured !== '' ? $configured : self::ADMIN_WA;
    }

    /**
     * Normalisasi nomor HP Indonesia ke format internasional 628xxx.
     */
    public function formatWa(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Kirim pesan WhatsApp (via API jika tersedia, atau catat log + return wa.me URL).
     */
    public function kirimWa(string $tujuan, string $pesan): array
    {
        $nomor = $this->formatWa($tujuan);

        if ($nomor === '') {
            return ['ok' => false, 'wa_url' => null];
        }

        $waUrl = 'https://wa.me/' . $nomor . '?text=' . rawurlencode($pesan);
        $token = config('salon.whatsapp_api_token');
        $apiUrl = config('salon.whatsapp_api_url', 'https://api.fonnte.com/send');

        $terkirimApi = false;

        if (!empty($token)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->timeout(5)->post($apiUrl, [
                    'target'  => $nomor,
                    'message' => $pesan,
                ]);

                $terkirimApi = $response->successful();
            } catch (\Throwable $e) {
                Log::warning('Gagal kirim WA via API: ' . $e->getMessage(), ['target' => $nomor]);
            }
        }

        Log::info('Notifikasi WhatsApp diproses', [
            'target'       => $nomor,
            'via_api'      => $terkirimApi,
            'pesan_ringkas'=> mb_substr($pesan, 0, 120),
        ]);

        return [
            'ok'      => true,
            'via_api' => $terkirimApi,
            'wa_url'  => $waUrl,
        ];
    }

    /**
     * Kirim pesan SMS (via SMS Gateway API jika tersedia, atau log + return sms: URI).
     */
    public function kirimSms(string $tujuan, string $pesan): array
    {
        $nomor = $this->formatWa($tujuan);

        if ($nomor === '') {
            return ['ok' => false, 'sms_url' => null];
        }

        $smsUrl = 'sms:+' . $nomor . '?body=' . rawurlencode($pesan);
        $apiUrl = config('salon.sms_api_url');
        $apiKey = config('salon.sms_api_key');

        $terkirimApi = false;

        if (!empty($apiUrl) && !empty($apiKey)) {
            try {
                $response = Http::timeout(5)->post($apiUrl, [
                    'api_key' => $apiKey,
                    'to'      => '+' . $nomor,
                    'message' => $pesan,
                ]);

                $terkirimApi = $response->successful();
            } catch (\Throwable $e) {
                Log::warning('Gagal kirim SMS via API: ' . $e->getMessage(), ['target' => $nomor]);
            }
        }

        Log::info('Notifikasi SMS diproses', [
            'target'        => '+' . $nomor,
            'via_api'       => $terkirimApi,
            'pesan_ringkas' => mb_substr($pesan, 0, 120),
        ]);

        return [
            'ok'      => true,
            'via_api' => $terkirimApi,
            'sms_url' => $smsUrl,
        ];
    }

    /**
     * Notifikasi reservasi berhasil dibuat:
     * 1. Kirim WA & SMS ke Pelanggan.
     * 2. Kirim WA ke Admin (082136438154) bahwa ada reservasi baru masuk.
     */
    public function notifikasiReservasiBerhasil(Reservasi $reservasi): array
    {
        $reservasi->loadMissing(['pelanggan', 'pegawai', 'perawatans', 'pembayaran']);

        $namaPelanggan = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp          = $reservasi->pelanggan->no_telepon ?? ($reservasi->pelanggan->user->phone ?? '');
        $tanggal       = \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d F Y');
        $jam           = substr((string) $reservasi->jam_mulai, 0, 5) . ' - ' . substr((string) $reservasi->jam_selesai, 0, 5) . ' WIB';
        $terapis       = $reservasi->pegawai->nama ?? '-';
        $total         = number_format((int) ($reservasi->pembayaran->jumlah ?? 0), 0, ',', '.');
        $linkNota      = url(URL::signedRoute('booking.nota.pdf', ['booking' => $reservasi->id], absolute: false));

        $pesanPelanggan = "Halo {$namaPelanggan},\n"
            . "Reservasi Anda di *Azzahra Salon & Spa Muslimah* berhasil dibuat!\n\n"
            . "Kode Booking: *{$reservasi->kode_reservasi}*\n"
            . "Tanggal: {$tanggal}\n"
            . "Jam: {$jam}\n"
            . "Terapis: {$terapis}\n"
            . "Total: Rp {$total}\n"
            . "Status: {$reservasi->status}\n\n"
            . "Unduh Nota PDF Anda: {$linkNota}\n"
            . "Silakan selesaikan pembayaran dalam 2 jam agar jadwal tidak dibatalkan otomatis.";

        $pesanSms = "Azzahra Salon: Booking {$reservasi->kode_reservasi} BERHASIL ({$tanggal}, {$jam}). Total Rp {$total}. Segera upload bukti bayar.";

        $waPelanggan  = $this->kirimWa($noHp, $pesanPelanggan);
        $smsPelanggan = $this->kirimSms($noHp, $pesanSms);

        // Notifikasi ke WA Admin (082136438154)
        $pesanAdmin = "[NOTIFIKASI RESERVASI BARU]\n"
            . "Kode: *{$reservasi->kode_reservasi}*\n"
            . "Pelanggan: {$namaPelanggan} ({$noHp})\n"
            . "Jadwal: {$tanggal} pukul {$jam}\n"
            . "Terapis: {$terapis}\n"
            . "Total: Rp {$total}\n"
            . "Sumber: " . ($reservasi->sumber === 'tamu' ? 'Tamu' : 'Akun Terdaftar');

        $waAdmin = $this->kirimWa($this->adminWa(), $pesanAdmin);

        return [
            'wa_pelanggan'  => $waPelanggan,
            'sms_pelanggan' => $smsPelanggan,
            'wa_admin'      => $waAdmin,
        ];
    }

    /**
     * Notifikasi saat Admin mengonfirmasi pembayaran (Lunas) & reservasi (Dikonfirmasi):
     * Mengirimkan Nota resmi + status berhasil via WhatsApp dan SMS ke pelanggan.
     */
    public function notifikasiPembayaranDikonfirmasi(Reservasi $reservasi): array
    {
        $reservasi->loadMissing(['pelanggan.user', 'pegawai', 'perawatans', 'pembayaran']);

        $namaPelanggan = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp          = $reservasi->pelanggan->no_telepon ?? ($reservasi->pelanggan->user->phone ?? '');
        $tanggal       = \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d F Y');
        $jam           = substr((string) $reservasi->jam_mulai, 0, 5) . ' - ' . substr((string) $reservasi->jam_selesai, 0, 5) . ' WIB';
        $terapis       = $reservasi->pegawai->nama ?? '-';
        $total         = number_format((int) ($reservasi->pembayaran->jumlah ?? 0), 0, ',', '.');
        $linkNota      = url(URL::signedRoute('booking.nota.pdf', ['booking' => $reservasi->id], absolute: false));

        $daftarLayanan = $reservasi->perawatans->map(function ($p) {
            $qty = (int) ($p->pivot->jumlah ?? 1);
            return "- {$p->nama}" . ($qty > 1 ? " (x{$qty})" : '');
        })->implode("\n");

        $pesanWa = "*PEMBAYARAN DIVERIFIKASI & RESERVASI DIKONFIRMASI*\n"
            . "Halo {$namaPelanggan},\n"
            . "Pembayaran Anda telah diverifikasi oleh Admin Azzahra Salon & Spa Muslimah.\n\n"
            . "*NOTA RESMI RESERVASI*\n"
            . "----------------------------------------\n"
            . "Kode Booking : *{$reservasi->kode_reservasi}*\n"
            . "Tanggal      : {$tanggal}\n"
            . "Jam          : {$jam}\n"
            . "Terapis      : {$terapis}\n"
            . "Status       : *LUNAS & DIKONFIRMASI*\n"
            . "----------------------------------------\n"
            . "Layanan:\n{$daftarLayanan}\n"
            . "----------------------------------------\n"
            . "Total Dibayar: *Rp {$total}*\n"
            . "Unduh Nota PDF: {$linkNota}\n\n"
            . "Kami tunggu kedatangan Anda sesuai jadwal. Terima kasih!";

        $pesanSms = "Azzahra Salon: Pembayaran {$reservasi->kode_reservasi} LUNAS & DIKONFIRMASI ({$tanggal}, {$jam}). Total Rp {$total}. Terima kasih!";

        return [
            'wa_pelanggan'  => $this->kirimWa($noHp, $pesanWa),
            'sms_pelanggan' => $this->kirimSms($noHp, $pesanSms),
        ];
    }

    /**
     * Notifikasi reservasi gagal / bentrok ke pelanggan lewat WA & SMS.
     */
    public function notifikasiReservasiGagal(?string $noHp, string $alasan): array
    {
        $pesan = "Mohon maaf, reservasi Anda di Azzahra Salon & Spa belum dapat diproses. Alasan: {$alasan}";

        return [
            'wa'  => $this->kirimWa((string) $noHp, $pesan),
            'sms' => $this->kirimSms((string) $noHp, $pesan),
        ];
    }

    /**
     * Notifikasi trouble / error sistem ke WA Admin (082136438154).
     */
    public function notifikasiTroubleAdmin(string $konteks, string $pesanError): void
    {
        $pesan = "[ALERT TROUBLE SISTEM - AZZAHRA]\n"
            . "Waktu: " . now('Asia/Jakarta')->format('d/m/Y H:i:s') . " WIB\n"
            . "Konteks: {$konteks}\n"
            . "Detail Error: {$pesanError}\n\n"
            . "Mohon segera ditindaklanjuti.";

        $this->kirimWa($this->adminWa(), $pesan);
    }

    /**
     * Notifikasi ke Admin saat pelanggan (akun atau tamu) mengunggah bukti pembayaran.
     */
    public function notifikasiBuktiBayarDiunggah(Reservasi $reservasi): void
    {
        $reservasi->loadMissing(['pelanggan', 'pembayaran']);

        $namaPelanggan = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp          = $reservasi->pelanggan->no_telepon ?? '-';
        $total         = number_format((int) ($reservasi->pembayaran->jumlah ?? 0), 0, ',', '.');
        $metode        = $reservasi->pembayaran->metode_pembayaran ?? '-';

        $pesan = "[BUKTI PEMBAYARAN MASUK]\n"
            . "Kode: *{$reservasi->kode_reservasi}*\n"
            . "Pelanggan: {$namaPelanggan} ({$noHp})\n"
            . "Metode: {$metode}\n"
            . "Total: Rp {$total}\n\n"
            . "Mohon segera periksa dan verifikasi di panel Admin.";

        $this->kirimWa($this->adminWa(), $pesan);
    }

    /**
     * Notifikasi ke Pelanggan saat bukti pembayaran ditolak oleh Admin.
     */
    public function notifikasiPembayaranDitolak(Reservasi $reservasi, string $alasan): void
    {
        $reservasi->loadMissing(['pelanggan.user']);

        $namaPelanggan = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp          = $reservasi->pelanggan->no_telepon ?? ($reservasi->pelanggan->user->phone ?? '');

        $pesan = "Halo {$namaPelanggan},\n"
            . "Bukti pembayaran untuk booking *{$reservasi->kode_reservasi}* belum dapat diverifikasi.\n"
            . "Alasan: {$alasan}\n\n"
            . "Silakan unggah ulang bukti pembayaran yang valid melalui website Azzahra Salon & Spa.";

        $pesanSms = "Azzahra Salon: Bukti bayar {$reservasi->kode_reservasi} ditolak ({$alasan}). Silakan unggah ulang di website.";

        $this->kirimWa($noHp, $pesan);
        $this->kirimSms($noHp, $pesanSms);
    }

    /**
     * Notifikasi pembatalan booking:
     * - Jika dibatalkan otomatis oleh sistem -> kirim WA ke Pelanggan.
     * - Jika dibatalkan oleh pelanggan -> kirim WA ke Admin.
     */
    public function notifikasiBookingDibatalkan(Reservasi $reservasi, ?string $alasan = null, bool $olehSistem = false): void
    {
        $reservasi->loadMissing(['pelanggan.user']);

        $namaPelanggan = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp          = $reservasi->pelanggan->no_telepon ?? ($reservasi->pelanggan->user->phone ?? '');
        $tanggal       = \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d F Y');
        $jam           = substr((string) $reservasi->jam_mulai, 0, 5);
        $ketAlasan     = $alasan ?: '-';

        if ($olehSistem) {
            $pesan = "Halo {$namaPelanggan},\n"
                . "Booking *{$reservasi->kode_reservasi}* ({$tanggal} pukul {$jam} WIB) telah dibatalkan otomatis.\n"
                . "Keterangan: {$ketAlasan}\n\n"
                . "Silakan buat booking baru jika masih ingin menjadwalkan perawatan.";

            $this->kirimWa($noHp, $pesan);
            return;
        }

        $pesanAdmin = "[PEMBATALAN BOOKING OLEH PELANGGAN]\n"
            . "Kode: *{$reservasi->kode_reservasi}*\n"
            . "Pelanggan: {$namaPelanggan} ({$noHp})\n"
            . "Jadwal: {$tanggal} pukul {$jam} WIB\n"
            . "Alasan: {$ketAlasan}";

        $this->kirimWa($this->adminWa(), $pesanAdmin);
    }

    /**
     * Pengingat jadwal perawatan hari ini ke Pelanggan.
     */
    public function notifikasiPengingatJadwal(Reservasi $reservasi): void
    {
        $reservasi->loadMissing(['pelanggan.user', 'pegawai', 'perawatans']);

        $namaPelanggan = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp          = $reservasi->pelanggan->no_telepon ?? ($reservasi->pelanggan->user->phone ?? '');
        $tanggal       = \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d F Y');
        $jam           = substr((string) $reservasi->jam_mulai, 0, 5) . ' - ' . substr((string) $reservasi->jam_selesai, 0, 5) . ' WIB';
        $terapis       = $reservasi->pegawai->nama ?? '-';

        $pesan = "Halo {$namaPelanggan},\n"
            . "Mengingatkan jadwal perawatan Anda hari ini di *Azzahra Salon & Spa Muslimah*:\n\n"
            . "Kode Booking: *{$reservasi->kode_reservasi}*\n"
            . "Tanggal: {$tanggal}\n"
            . "Jam: {$jam}\n"
            . "Terapis: {$terapis}\n"
            . "Status: {$reservasi->status}\n\n"
            . "Kami tunggu kedatangan Anda!";

        $this->kirimWa($noHp, $pesan);
    }

    /**
     * Kirim ringkasan agenda reservasi hari ini ke WA Admin.
     */
    public function notifikasiRingkasanHarianAdmin(int $jumlah, string $daftarRingkas): void
    {
        $tanggal = now('Asia/Jakarta')->translatedFormat('d F Y');

        $pesan = "[AGENDA SALON HARI INI - {$tanggal}]\n"
            . "Total reservasi aktif: *{$jumlah}*\n\n"
            . $daftarRingkas;

        $this->kirimWa($this->adminWa(), $pesan);
    }

    /**
     * Membuat tautan WhatsApp berisi Nota lengkap untuk dikirim ke nomor WA pelanggan.
     */
    public function linkNotaWa(Reservasi $reservasi): string
    {
        $reservasi->loadMissing(['pelanggan.user', 'pegawai', 'perawatans', 'pembayaran']);

        $nama    = $reservasi->pelanggan->nama ?? 'Pelanggan';
        $noHp    = $reservasi->pelanggan->no_telepon ?? ($reservasi->pelanggan->user->phone ?? '');
        $nomorWa = $this->formatWa($noHp);
        $tanggal = \Carbon\Carbon::parse($reservasi->tanggal)->translatedFormat('d F Y');
        $jam     = substr((string) $reservasi->jam_mulai, 0, 5) . ' - ' . substr((string) $reservasi->jam_selesai, 0, 5) . ' WIB';
        $terapis = $reservasi->pegawai->nama ?? '-';
        $total   = number_format((int) ($reservasi->pembayaran->jumlah ?? 0), 0, ',', '.');
        $status  = $reservasi->status;

        $daftarLayanan = $reservasi->perawatans->map(function ($p) {
            $qty = (int) ($p->pivot->jumlah ?? 1);
            return "- {$p->nama}" . ($qty > 1 ? " (x{$qty})" : '');
        })->implode("\n");

        $teks = "*NOTA RESERVASI AZZAHRA SALON & SPA*\n"
            . "----------------------------------------\n"
            . "Kode Booking : *{$reservasi->kode_reservasi}*\n"
            . "Nama         : {$nama}\n"
            . "Tanggal      : {$tanggal}\n"
            . "Jam          : {$jam}\n"
            . "Terapis      : {$terapis}\n"
            . "Status       : {$status}\n"
            . "----------------------------------------\n"
            . "Layanan:\n{$daftarLayanan}\n"
            . "----------------------------------------\n"
            . "Total Biaya  : *Rp {$total}*\n"
            . "Unduh Nota PDF: " . url(URL::signedRoute('booking.nota.pdf', ['booking' => $reservasi->id], absolute: false)) . "\n\n"
            . "Terima kasih telah mempercayakan perawatan Anda bersama Azzahra Salon & Spa Muslimah.";

        return 'https://wa.me/' . ($nomorWa ?: self::ADMIN_WA) . '?text=' . rawurlencode($teks);
    }
}
