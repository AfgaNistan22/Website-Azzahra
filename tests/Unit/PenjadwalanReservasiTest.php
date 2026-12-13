<?php

namespace Tests\Unit;

use App\Services\PenjadwalanReservasi;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class PenjadwalanReservasiTest extends TestCase
{
    private PenjadwalanReservasi $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PenjadwalanReservasi();
    }

    /**
     * Uji konversi string jam ke menit sejak tengah malam.
     */
    public function test_konversi_jam_ke_menit(): void
    {
        $this->assertEquals(540, $this->service->keMenit('09:00'));
        $this->assertEquals(630, $this->service->keMenit('10:30'));
        $this->assertEquals(1020, $this->service->keMenit('17:00'));
    }

    /**
     * Uji konversi menit integer kembali ke format string jam "HH:MM".
     */
    public function test_konversi_menit_ke_jam(): void
    {
        $this->assertEquals('09:00', $this->service->keJam(540));
        $this->assertEquals('10:30', $this->service->keJam(630));
        $this->assertEquals('17:00', $this->service->keJam(1020));
    }

    /**
     * Uji validasi jam operasional salon (09:00 - 17:00).
     */
    public function test_validasi_jam_di_luar_operasional(): void
    {
        $besok = Carbon::tomorrow(PenjadwalanReservasi::ZONA_WAKTU)->toDateString();

        // Terlalu pagi (< 09:00)
        $mulaiPagi = $this->service->keMenit('08:30');
        $selesaiPagi = $this->service->keMenit('09:30');
        $errorPagi = $this->service->validasiWaktu($besok, $mulaiPagi, $selesaiPagi);
        $this->assertNotNull($errorPagi);
        $this->assertStringContainsString('09:00', $errorPagi);

        // Melewati jam tutup (> 17:00)
        $mulaiSore = $this->service->keMenit('16:30');
        $selesaiSore = $this->service->keMenit('17:30');
        $errorSore = $this->service->validasiWaktu($besok, $mulaiSore, $selesaiSore);
        $this->assertNotNull($errorSore);
        $this->assertStringContainsString('17:00', $errorSore);

        // Jam selesai lebih kecil dari jam mulai
        $errorTerbalik = $this->service->validasiWaktu($besok, 600, 500);
        $this->assertNotNull($errorTerbalik);

        // Jadwal valid di hari esok
        $validMulai = $this->service->keMenit('10:00');
        $validSelesai = $this->service->keMenit('11:30');
        $this->assertNull($this->service->validasiWaktu($besok, $validMulai, $validSelesai));
    }

    /**
     * Uji validasi tanggal di masa lalu.
     */
    public function test_validasi_tanggal_di_masa_lalu(): void
    {
        $kemarin = Carbon::yesterday(PenjadwalanReservasi::ZONA_WAKTU)->toDateString();
        $mulai = $this->service->keMenit('10:00');
        $selesai = $this->service->keMenit('11:00');

        $error = $this->service->validasiWaktu($kemarin, $mulai, $selesai);
        $this->assertNotNull($error);
        $this->assertStringContainsString('sebelum hari ini', $error);
    }

    /**
     * Uji cekKetersediaan termasuk skenario tersedia, tunggu, bentrok, dan efek domino.
     */
    public function test_cek_ketersediaan_dan_efek_domino(): void
    {
        $besok = Carbon::tomorrow(PenjadwalanReservasi::ZONA_WAKTU)->toDateString();

        $mock = $this->getMockBuilder(PenjadwalanReservasi::class)
            ->onlyMethods(['reservasiTerapis'])
            ->getMock();

        $mock->method('reservasiTerapis')->willReturn(collect([
            (object) ['id' => 1, 'jam_mulai' => '10:00:00', 'jam_selesai' => '11:00:00', 'status' => 'Dikonfirmasi'],
            (object) ['id' => 2, 'jam_mulai' => '11:10:00', 'jam_selesai' => '12:00:00', 'status' => 'Dikonfirmasi'],
        ]));

        // Kosong: 09:00 - 09:45
        $tersedia = $mock->cekKetersediaan($besok, 1, 540, 585);
        $this->assertSame('tersedia', $tersedia['status']);

        // Tunggu (overlap 10 menit <= 15 menit): 10:50 - 11:05
        $tunggu = $mock->cekKetersediaan($besok, 1, 650, 665);
        $this->assertSame('tunggu', $tunggu['status']);
        $this->assertSame(10, $tunggu['wait_minutes']);

        // Efek domino: 10:50 - 11:25 (tunggu R1 10 menit -> geser ke 11:00-11:35 -> tabrak R2 25 menit > 15)
        $domino = $mock->cekKetersediaan($besok, 1, 650, 685);
        $this->assertSame('bentrok', $domino['status']);
        $this->assertSame(25, $domino['overlap_maks']);
    }
}
