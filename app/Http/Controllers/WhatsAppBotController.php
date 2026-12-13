<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Webhook Bot WhatsApp (Fonnte) untuk Tanya-Jawab Otomatis Lupa Password.
 */
class WhatsAppBotController extends Controller
{
    public function __construct(private NotifikasiService $notifikasi)
    {
    }

    public function webhook(Request $request)
    {
        // Verifikasi webhook secret jika dikonfigurasi di .env (WHATSAPP_WEBHOOK_SECRET)
        $secret = (string) config('salon.whatsapp_webhook_secret', '');
        if ($secret !== '') {
            $incomingSecret = (string) ($request->header('X-Webhook-Secret') ?? $request->input('secret', ''));
            if (! hash_equals($secret, $incomingSecret)) {
                Log::warning('Bot WA: Webhook ditolak karena secret tidak valid', ['ip' => $request->ip()]);
                return response()->json(['status' => 'unauthorized'], 403);
            }
        }

        $sender  = (string) $request->input('sender', '');
        $message = trim((string) $request->input('message', ''));

        if ($sender === '' || $message === '') {
            return response()->json(['status' => 'ignored']);
        }

        $upper = strtoupper($message);

        // 1. Jika user hanya mengetik "LUPA PASSWORD" atau "RESET PASSWORD"
        if (in_array($upper, ['LUPA PASSWORD', 'RESET PASSWORD', 'LUPA SANDI'], true)) {
            $balasan = "Halo! Saya *Bot CS Azzahra Salon & Spa*.\n\n"
                . "Untuk mengatur ulang kata sandi Anda, silakan balas dengan format:\n"
                . "*LUPA PASSWORD email_terdaftar@anda.com*\n\n"
                . "Contoh: _LUPA PASSWORD alya@gmail.com_";

            $this->notifikasi->kirimWa($sender, $balasan);

            return response()->json(['status' => 'replied_instruction']);
        }

        // 2. Jika user mengirim "LUPA PASSWORD <email>"
        if (preg_match('/^(?:LUPA\s+PASSWORD|RESET\s+PASSWORD|LUPA\s+SANDI)\s+(\S+@\S+\.\S+)$/i', $message, $match)) {
            $email = strtolower(trim($match[1]));
            $user  = User::with('pelanggan')->where('email', $email)->first();

            if (! $user) {
                $this->notifikasi->kirimWa(
                    $sender,
                    "Maaf, email *{$email}* tidak terdaftar di sistem Azzahra Salon & Spa."
                );

                return response()->json(['status' => 'email_not_found']);
            }

            // Akun admin tidak boleh di-reset lewat bot WhatsApp publik
            if ($user->isAdmin()) {
                $this->notifikasi->kirimWa(
                    $sender,
                    "Maaf, reset kata sandi untuk akun pengelola tidak dapat dilakukan melalui Bot WhatsApp."
                );

                return response()->json(['status' => 'forbidden_role']);
            }

            // Verifikasi keamanan: nomor WA akun wajib terdaftar dan cocok dengan pengirim
            $senderNorm = $this->notifikasi->formatWa($sender);
            $userWa     = $this->notifikasi->formatWa($user->phone ?? ($user->pelanggan->no_telepon ?? ''));

            if ($userWa === '' || $senderNorm === '' || $senderNorm !== $userWa) {
                $this->notifikasi->kirimWa(
                    $sender,
                    "Maaf, nomor WhatsApp Anda tidak cocok atau belum terdaftar pada akun *{$email}*. Silakan hubungi Admin (082136438154)."
                );

                return response()->json(['status' => 'phone_mismatch']);
            }

            // Buat kata sandi sementara yang lebih kuat dan simpan
            $passwordBaru = 'Azh!' . Str::upper(Str::random(4)) . random_int(1000, 9999);
            $user->update([
                'password' => Hash::make($passwordBaru),
            ]);

            History::create([
                'user_name' => $user->name,
                'aktivitas' => 'Reset Password (Bot WA)',
                'modul'     => 'Auth',
                'waktu'     => now(),
            ]);

            $balasan = "Halo *{$user->name}*,\n\n"
                . "Kata sandi akun Anda berhasil diatur ulang oleh Bot CS Azzahra.\n\n"
                . "Email: {$user->email}\n"
                . "Kata Sandi Sementara: *{$passwordBaru}*\n\n"
                . "Silakan login dan segera ubah kata sandi Anda melalui menu Profil.";

            $this->notifikasi->kirimWa($sender, $balasan);

            Log::info('Bot WA: Reset password berhasil', ['user_id' => $user->id, 'sender' => $senderNorm]);

            return response()->json(['status' => 'password_reset']);
        }

        return response()->json(['status' => 'ok']);
    }
}
