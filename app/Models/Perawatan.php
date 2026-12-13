<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perawatan extends Model
{
    use HasFactory;

    protected $table = 'perawatan';

    protected $fillable = [
        'nama',
        'kategori_id',
        'deskripsi',
        'durasi',
        'harga',
        'harga_sedang',
        'harga_panjang',
        'foto',
    ];

    protected $casts = [
        'kategori_id' => 'integer',
        'durasi' => 'integer',
        'harga' => 'integer',
        'harga_sedang' => 'integer',
        'harga_panjang' => 'integer',
    ];

    /**
     * Cek apakah layanan memiliki variasi harga berdasarkan panjang rambut.
     */
    public function punyaVariasiPanjang(): bool
    {
        return !is_null($this->harga_sedang) || !is_null($this->harga_panjang);
    }

    /**
     * Ambil harga dan label panjang rambut yang valid untuk layanan ini.
     */
    public function hargaUntukPanjang(?string $panjang): array
    {
        $panjang = strtolower(trim((string) $panjang));

        if (! $this->punyaVariasiPanjang()) {
            return ['harga' => (int) $this->harga, 'panjang' => null];
        }

        if ($panjang === 'sedang' && !is_null($this->harga_sedang)) {
            return ['harga' => (int) $this->harga_sedang, 'panjang' => 'sedang'];
        }

        if ($panjang === 'panjang' && !is_null($this->harga_panjang)) {
            return ['harga' => (int) $this->harga_panjang, 'panjang' => 'panjang'];
        }

        return ['harga' => (int) $this->harga, 'panjang' => 'pendek'];
    }

    /**
     * Relasi ke kategori perawatan.
     */
    public function kategori()
    {
        return $this->belongsTo(
            KategoriPerawatan::class,
            'kategori_id'
        );
    }

    /**
     * Relasi ke reservasi.
     */
    public function reservasi()
    {
        return $this->belongsToMany(
            Reservasi::class,
            'reservasi_perawatan',
            'perawatan_id',
            'reservasi_id'
        )->withPivot([
            'jumlah',
            'harga',
            'durasi',
            'panjang_rambut',
        ])->withTimestamps();
    }
}