<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokPenerima extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelompok',
        'kategori',
        'jumlah_penerima',
        'penerima_porsi_besar',
        'penerima_porsi_kecil',
        'porsi_terkemas',
        'terkemas_porsi_besar',
        'terkemas_porsi_kecil',
        'titik_antar',
        'estimasi_waktu_tempuh_menit',
        'latitude',
        'longitude',
        'gmaps_url',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function jadwalProduksis()
    {
        return $this->hasMany(JadwalProduksi::class);
    }

    public function pengantaranTitiks()
    {
        return $this->hasMany(PengantaranTitik::class);
    }

    /**
     * Query koordinat atau alamat untuk Google Maps embed dan pencarian.
     */
    public function gmapsQuery(): string
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return $this->latitude . ',' . $this->longitude;
        }

        return trim($this->nama_kelompok . ', ' . ($this->titik_antar ?: 'Kota Parepare, Sulawesi Selatan'));
    }

    /**
     * Tautan langsung ke pin sekolah di Google Maps.
     */
    public function gmapsUrl(): string
    {
        if (!empty($this->gmaps_url)) {
            return $this->gmaps_url;
        }

        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($this->gmapsQuery());
    }
}

