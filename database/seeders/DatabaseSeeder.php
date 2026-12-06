<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BahanBaku;
use App\Models\DataGizi;
use App\Models\KelompokPenerima;
use App\Models\Menu;
use App\Models\MenuBahan;
use App\Models\JadwalProduksi;
use App\Models\AlurOperasional;
use App\Models\PengantaranTitik;
use App\Models\KpiPrediksi;
use App\Services\KpiService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data realistis SPPG Ujung Lare, Kota Parepare:
     * - 28 titik penerima manfaat aktif (16 Posyandu = 488 PM, 12 Sekolah = 2.263 PM; Total PM = 2.751)
     * - 20 menu harian (1 bulan terakhir / 4 minggu kerja Senin–Jumat) sesuai data gizi Excel
     * - Jadwal produksi, alur operasional, titik pengantaran, dan KPI mingguan 1 bulan terakhir
     */
    public function run(): void
    {
        // 1. Akun Pengguna (Admin SPPG & Ahli Gizi)
        User::firstOrCreate(
            ['username' => 'admin_uji'],
            [
                'name' => 'Admin SPPG Ujung Lare',
                'email' => 'admin@mbg-nutriview.id',
                'password' => Hash::make('Admin#Uji2026'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'gizi_uji'],
            [
                'name' => 'Ahli Gizi SPPG Parepare',
                'email' => 'gizi@mbg-nutriview.id',
                'password' => Hash::make('Gizi#Uji2026'),
                'role' => 'ahli_gizi',
            ]
        );

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Koordinator Dapur Ujung Lare',
                'email' => 'koordinator@sppg-parepare.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'gizi'],
            [
                'name' => 'Rahmawati, S.Gz',
                'email' => 'rahmawati.gizi@sppg-parepare.id',
                'password' => Hash::make('gizi123'),
                'role' => 'ahli_gizi',
            ]
        );

        // 2. Master Data Gizi Baku per 100g (Tabel Komposisi Pangan Indonesia / TKPI)
        $dataGizi = [
            ['nama_bahan' => 'Beras putih',     'energi_kkal' => 360.00, 'protein_g' => 6.80,  'lemak_g' => 0.70,  'karbohidrat_g' => 78.90, 'serat_g' => 0.40, 'vitamin_mineral' => 'Fe 1.8 mg, Ca 10 mg', 'sumber_catatan' => 'Tabel Komposisi Pangan Indonesia (TKPI)'],
            ['nama_bahan' => 'Daging ayam',     'energi_kkal' => 165.00, 'protein_g' => 31.00, 'lemak_g' => 3.60,  'karbohidrat_g' => 0.00,  'serat_g' => 0.00, 'vitamin_mineral' => 'Fe 1.5 mg, Vit A 80 µg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Daging sapi',     'energi_kkal' => 207.00, 'protein_g' => 18.80, 'lemak_g' => 14.00, 'karbohidrat_g' => 0.00,  'serat_g' => 0.00, 'vitamin_mineral' => 'Fe 2.8 mg, Zn 4.5 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Ikan dori',       'energi_kkal' => 98.00,  'protein_g' => 18.50, 'lemak_g' => 2.40,  'karbohidrat_g' => 0.00,  'serat_g' => 0.00, 'vitamin_mineral' => 'Omega-3, Selenium, Ca 18 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Ikan bandeng',    'energi_kkal' => 129.00, 'protein_g' => 20.00, 'lemak_g' => 4.80,  'karbohidrat_g' => 0.00,  'serat_g' => 0.00, 'vitamin_mineral' => 'Ca 20 mg, Fosfor 150 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Telur ayam',      'energi_kkal' => 154.00, 'protein_g' => 12.40, 'lemak_g' => 10.80, 'karbohidrat_g' => 0.70,  'serat_g' => 0.00, 'vitamin_mineral' => 'Vit A 140 µg, Fe 2.7 mg, Ca 54 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Tempe kedelai',   'energi_kkal' => 201.00, 'protein_g' => 20.80, 'lemak_g' => 8.80,  'karbohidrat_g' => 13.50, 'serat_g' => 1.40, 'vitamin_mineral' => 'Fe 4.0 mg, Ca 155 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Tahu putih',      'energi_kkal' => 80.00,  'protein_g' => 10.90, 'lemak_g' => 4.70,  'karbohidrat_g' => 0.80,  'serat_g' => 0.10, 'vitamin_mineral' => 'Ca 223 mg, Fe 3.4 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Sawi hijau',      'energi_kkal' => 28.00,  'protein_g' => 2.30,  'lemak_g' => 0.30,  'karbohidrat_g' => 4.00,  'serat_g' => 2.50, 'vitamin_mineral' => 'Vit A 300 µg, Vit C 50 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Kol putih',       'energi_kkal' => 25.00,  'protein_g' => 1.40,  'lemak_g' => 0.20,  'karbohidrat_g' => 5.30,  'serat_g' => 2.50, 'vitamin_mineral' => 'Vit C 36 mg, Ca 46 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Wortel',          'energi_kkal' => 36.00,  'protein_g' => 1.00,  'lemak_g' => 0.60,  'karbohidrat_g' => 7.90,  'serat_g' => 2.80, 'vitamin_mineral' => 'Vit A 835 µg, Kalium 245 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Labu siam',       'energi_kkal' => 30.00,  'protein_g' => 0.60,  'lemak_g' => 0.10,  'karbohidrat_g' => 6.70,  'serat_g' => 1.70, 'vitamin_mineral' => 'Vit C 18 mg, Folat 93 µg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Kacang panjang',  'energi_kkal' => 31.00,  'protein_g' => 2.30,  'lemak_g' => 0.10,  'karbohidrat_g' => 5.30,  'serat_g' => 2.70, 'vitamin_mineral' => 'Vit C 20 mg, Ca 50 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Jagung manis',    'energi_kkal' => 96.00,  'protein_g' => 3.40,  'lemak_g' => 1.50,  'karbohidrat_g' => 21.00, 'serat_g' => 2.40, 'vitamin_mineral' => 'Vit B1 0.15 mg, Folat 46 µg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Semangka',        'energi_kkal' => 28.00,  'protein_g' => 0.50,  'lemak_g' => 0.20,  'karbohidrat_g' => 6.90,  'serat_g' => 0.40, 'vitamin_mineral' => 'Vit A 50 µg, Vit C 6 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Melon',           'energi_kkal' => 37.00,  'protein_g' => 0.60,  'lemak_g' => 0.40,  'karbohidrat_g' => 7.80,  'serat_g' => 0.90, 'vitamin_mineral' => 'Vit C 36 mg, Kalium 267 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Pisang mas',      'energi_kkal' => 127.00, 'protein_g' => 1.40,  'lemak_g' => 0.20,  'karbohidrat_g' => 33.60, 'serat_g' => 2.20, 'vitamin_mineral' => 'Vit C 10 mg, Kalium 358 mg', 'sumber_catatan' => 'TKPI'],
            ['nama_bahan' => 'Apel hijau',      'energi_kkal' => 58.00,  'protein_g' => 0.30,  'lemak_g' => 0.40,  'karbohidrat_g' => 14.90, 'serat_g' => 2.60, 'vitamin_mineral' => 'Vit C 5 mg, Kalium 107 mg', 'sumber_catatan' => 'TKPI'],
        ];

        foreach ($dataGizi as $dg) {
            DataGizi::updateOrCreate(
                ['nama_bahan' => $dg['nama_bahan']],
                array_merge(['basis_berat_gram' => 100], $dg)
            );
        }

        // 3. Kelompok Penerima Manfaat SPPG Ujung Lare (Data Real: 16 Posyandu = 488 PM, 12 Sekolah = 2.263 PM, Total = 2.751 PM)
        // Posyandu: Balita -> Porsi Kecil (355), Ibu Menyusui (99) + Ibu Hamil (34) -> Porsi Besar (133)
        $penerimaList = [
            // --- POSYANDU (16 aktif, total 488 PM; Kecil 355, Besar 133) ---
            ['nama' => 'Posyandu Flamboyan 1', 'kategori' => 'Posyandu', 'kecil' => 37, 'besar' => 11, 'titik' => 'Kel. Ujung Lare (Posyandu Flamboyan 1), Parepare', 'menit' => 10, 'lat' => -4.0061, 'lng' => 119.6311],
            ['nama' => 'Posyandu Flamboyan 2', 'kategori' => 'Posyandu', 'kecil' => 38, 'besar' => 13, 'titik' => 'Kel. Ujung Lare (Posyandu Flamboyan 2), Parepare', 'menit' => 11, 'lat' => -4.0065, 'lng' => 119.6318],
            ['nama' => 'Posyandu Flamboyan 3', 'kategori' => 'Posyandu', 'kecil' => 18, 'besar' => 11, 'titik' => 'Kel. Ujung Lare (Posyandu Flamboyan 3), Parepare', 'menit' => 12, 'lat' => -4.0069, 'lng' => 119.6324],
            ['nama' => 'Posyandu Mawar 1',     'kategori' => 'Posyandu', 'kecil' => 16, 'besar' => 1,  'titik' => 'Kel. Ujung Baru (Posyandu Mawar 1), Parepare',     'menit' => 12, 'lat' => -4.0074, 'lng' => 119.6305],
            ['nama' => 'Posyandu Mawar 2',     'kategori' => 'Posyandu', 'kecil' => 19, 'besar' => 9,  'titik' => 'Kel. Ujung Baru (Posyandu Mawar 2), Parepare',     'menit' => 13, 'lat' => -4.0078, 'lng' => 119.6309],
            ['nama' => 'Posyandu Mawar 3',     'kategori' => 'Posyandu', 'kecil' => 23, 'besar' => 6,  'titik' => 'Kel. Ujung Baru (Posyandu Mawar 3), Parepare',     'menit' => 13, 'lat' => -4.0081, 'lng' => 119.6314],
            ['nama' => 'Posyandu Mawar 4',     'kategori' => 'Posyandu', 'kecil' => 22, 'besar' => 17, 'titik' => 'Kel. Ujung Baru (Posyandu Mawar 4), Parepare',     'menit' => 14, 'lat' => -4.0085, 'lng' => 119.6319],
            ['nama' => 'Posyandu Mawar 5',     'kategori' => 'Posyandu', 'kecil' => 31, 'besar' => 11, 'titik' => 'Kel. Ujung Baru (Posyandu Mawar 5), Parepare',     'menit' => 14, 'lat' => -4.0088, 'lng' => 119.6322],
            ['nama' => 'Posyandu Mawar 6',     'kategori' => 'Posyandu', 'kecil' => 28, 'besar' => 10, 'titik' => 'Kel. Ujung Baru (Posyandu Mawar 6), Parepare',     'menit' => 15, 'lat' => -4.0091, 'lng' => 119.6326],
            ['nama' => 'Posyandu Mawar 7',     'kategori' => 'Posyandu', 'kecil' => 26, 'besar' => 7,  'titik' => 'Kel. Ujung Baru (Posyandu Mawar 7), Parepare',     'menit' => 15, 'lat' => -4.0095, 'lng' => 119.6330],
            ['nama' => 'Posyandu Mawar 8',     'kategori' => 'Posyandu', 'kecil' => 18, 'besar' => 10, 'titik' => 'Kel. Ujung Baru (Posyandu Mawar 8), Parepare',     'menit' => 16, 'lat' => -4.0099, 'lng' => 119.6334],
            ['nama' => 'Posyandu Mawar 9',     'kategori' => 'Posyandu', 'kecil' => 16, 'besar' => 6,  'titik' => 'Kel. Ujung Baru (Posyandu Mawar 9), Parepare',     'menit' => 16, 'lat' => -4.0102, 'lng' => 119.6338],
            ['nama' => 'Posyandu Melati 1',    'kategori' => 'Posyandu', 'kecil' => 8,  'besar' => 2,  'titik' => 'Kec. Soreang (Posyandu Melati 1), Parepare',       'menit' => 14, 'lat' => -4.0052, 'lng' => 119.6295],
            ['nama' => 'Posyandu Melati 2',    'kategori' => 'Posyandu', 'kecil' => 17, 'besar' => 7,  'titik' => 'Kec. Soreang (Posyandu Melati 2), Parepare',       'menit' => 15, 'lat' => -4.0049, 'lng' => 119.6299],
            ['nama' => 'Posyandu Melati 3',    'kategori' => 'Posyandu', 'kecil' => 13, 'besar' => 5,  'titik' => 'Kec. Soreang (Posyandu Melati 3), Parepare',       'menit' => 16, 'lat' => -4.0046, 'lng' => 119.6303],
            ['nama' => 'Posyandu Melati 4',    'kategori' => 'Posyandu', 'kecil' => 25, 'besar' => 7,  'titik' => 'Kec. Soreang (Posyandu Melati 4), Parepare',       'menit' => 17, 'lat' => -4.0042, 'lng' => 119.6308],

            // --- SEKOLAH (12 sekolah, total 2.263 PM; Kecil 474, Besar 1.789) ---
            ['nama' => 'TK Aisyah 1',        'kategori' => 'PAUD / TK',       'kecil' => 37, 'besar' => 5,    'titik' => 'TK Aisyah 1, Kota Parepare',                   'menit' => 10, 'lat' => -4.0063, 'lng' => 119.6321],
            ['nama' => 'TK Aisyah 3',        'kategori' => 'PAUD / TK',       'kecil' => 57, 'besar' => 4,    'titik' => 'TK Aisyah 3, Kota Parepare',                   'menit' => 12, 'lat' => -4.0068, 'lng' => 119.6327],
            ['nama' => 'SD Neg. 38',         'kategori' => 'Siswa SD',        'kecil' => 71, 'besar' => 76,   'titik' => 'SD Negeri 38, Kota Parepare',                  'menit' => 13, 'lat' => -4.0072, 'lng' => 119.6331],
            ['nama' => 'SD Neg. 19',         'kategori' => 'Siswa SD',        'kecil' => 90, 'besar' => 120,  'titik' => 'SD Negeri 19, Kota Parepare',                  'menit' => 14, 'lat' => -4.0076, 'lng' => 119.6335],
            ['nama' => 'SD Neg. 2',          'kategori' => 'Siswa SD',        'kecil' => 75, 'besar' => 74,   'titik' => 'SD Negeri 2, Kota Parepare',                   'menit' => 12, 'lat' => -4.0080, 'lng' => 119.6285],
            ['nama' => 'SD Neg. 14',         'kategori' => 'Siswa SD',        'kecil' => 70, 'besar' => 74,   'titik' => 'SD Negeri 14, Kota Parepare',                  'menit' => 14, 'lat' => -4.0084, 'lng' => 119.6290],
            ['nama' => 'SD Neg. 26',         'kategori' => 'Siswa SD',        'kecil' => 32, 'besar' => 53,   'titik' => 'SD Negeri 26, Kota Parepare',                  'menit' => 15, 'lat' => -4.0088, 'lng' => 119.6295],
            ['nama' => 'SD Muhammadiyah 1',  'kategori' => 'Siswa SD',        'kecil' => 23, 'besar' => 30,   'titik' => 'SD Muhammadiyah 1, Kota Parepare',             'menit' => 13, 'lat' => -4.0092, 'lng' => 119.6278],
            ['nama' => 'SD DDI Ujung Baru',  'kategori' => 'Siswa SD',        'kecil' => 19, 'besar' => 27,   'titik' => 'SD DDI Ujung Baru, Kota Parepare',             'menit' => 14, 'lat' => -4.0096, 'lng' => 119.6312],
            ['nama' => 'MTs Al-Furqan',      'kategori' => 'Siswa SMP / MTs', 'kecil' => 0,  'besar' => 153,  'titik' => 'MTs Al-Furqan, Kota Parepare',                 'menit' => 16, 'lat' => -4.0058, 'lng' => 119.6288],
            ['nama' => 'SMP Neg. 2',         'kategori' => 'Siswa SMP / MTs', 'kecil' => 0,  'besar' => 1063, 'titik' => 'Jl. Lahalede No. 84, SMP Negeri 2 Parepare',   'menit' => 18, 'lat' => -4.0055, 'lng' => 119.6304],
            ['nama' => 'SMK DDI Ujung Baru', 'kategori' => 'Siswa SMA / SMK', 'kecil' => 0,  'besar' => 110,  'titik' => 'SMK DDI Ujung Baru, Kota Parepare',            'menit' => 17, 'lat' => -4.0098, 'lng' => 119.6318],
        ];

        $kelompokMap = [];
        foreach ($penerimaList as $p) {
            $total = $p['kecil'] + $p['besar'];
            $kelompokMap[$p['nama']] = KelompokPenerima::updateOrCreate(
                ['nama_kelompok' => $p['nama']],
                [
                    'kategori' => $p['kategori'],
                    'jumlah_penerima' => $total,
                    'penerima_porsi_besar' => $p['besar'],
                    'penerima_porsi_kecil' => $p['kecil'],
                    'porsi_terkemas' => $total,
                    'terkemas_porsi_besar' => $p['besar'],
                    'terkemas_porsi_kecil' => $p['kecil'],
                    'titik_antar' => $p['titik'],
                    'estimasi_waktu_tempuh_menit' => $p['menit'],
                    'latitude' => $p['lat'],
                    'longitude' => $p['lng'],
                    'gmaps_url' => "https://www.google.com/maps/search/?api=1&query={$p['lat']},{$p['lng']}",
                ]
            );
        }

        $totalPm = 2751;
        $totalBesar = 1922;
        $totalKecil = 829;
        $smpn2 = $kelompokMap['SMP Neg. 2'];
        $sdn19 = $kelompokMap['SD Neg. 19'];
        $sdn2 = $kelompokMap['SD Neg. 2'];
        $sdn38 = $kelompokMap['SD Neg. 38'];
        $flamboyan1 = $kelompokMap['Posyandu Flamboyan 1'];

        // 4. Stok Bahan Baku Gudang Dapur (Segar & Terkelola untuk Skala 2.751 Porsi)
        $bahanBakuData = [
            ['nama_bahan' => 'Beras putih',    'kode_lot' => 'BRS-01', 'kategori' => 'nasi',  'stok_kg' => 320.00, 'is_utama' => true,  'exp_days' => 180, 'supplier' => 'UD Sumber Pangan Parepare'],
            ['nama_bahan' => 'Daging ayam',    'kode_lot' => 'AYM-01', 'kategori' => 'lauk',  'stok_kg' => 160.00, 'is_utama' => true,  'exp_days' => 3,   'supplier' => 'Peternakan Ayam Sidrap'],
            ['nama_bahan' => 'Daging sapi',    'kode_lot' => 'SPI-01', 'kategori' => 'lauk',  'stok_kg' => 110.00, 'is_utama' => true,  'exp_days' => 3,   'supplier' => 'RPH Parepare'],
            ['nama_bahan' => 'Ikan dori',      'kode_lot' => 'DRI-01', 'kategori' => 'lauk',  'stok_kg' => 120.00, 'is_utama' => true,  'exp_days' => 4,   'supplier' => 'Cold Storage Makassar'],
            ['nama_bahan' => 'Ikan bandeng',   'kode_lot' => 'BDG-01', 'kategori' => 'lauk',  'stok_kg' => 115.00, 'is_utama' => true,  'exp_days' => 3,   'supplier' => 'TPI Lappa Parepare'],
            ['nama_bahan' => 'Telur ayam',     'kode_lot' => 'TLR-01', 'kategori' => 'lauk',  'stok_kg' => 110.00, 'is_utama' => true,  'exp_days' => 10,  'supplier' => 'Peternakan Sidrap'],
            ['nama_bahan' => 'Tempe kedelai',  'kode_lot' => 'TMP-01', 'kategori' => 'lauk',  'stok_kg' => 95.00,  'is_utama' => false, 'exp_days' => 3,   'supplier' => 'Sentra Tempe Ujung Lare'],
            ['nama_bahan' => 'Tahu putih',     'kode_lot' => 'THU-01', 'kategori' => 'lauk',  'stok_kg' => 90.00,  'is_utama' => false, 'exp_days' => 3,   'supplier' => 'Sentra Tahu Soreang'],
            ['nama_bahan' => 'Sawi hijau',     'kode_lot' => 'SWI-01', 'kategori' => 'sayur', 'stok_kg' => 75.00,  'is_utama' => false, 'exp_days' => 3,   'supplier' => 'Pasar Lakessi Parepare'],
            ['nama_bahan' => 'Kol putih',      'kode_lot' => 'KOL-01', 'kategori' => 'sayur', 'stok_kg' => 70.00,  'is_utama' => false, 'exp_days' => 4,   'supplier' => 'Pasar Lakessi Parepare'],
            ['nama_bahan' => 'Wortel',         'kode_lot' => 'WRT-01', 'kategori' => 'sayur', 'stok_kg' => 65.00,  'is_utama' => false, 'exp_days' => 6,   'supplier' => 'Kelompok Tani Enrekang'],
            ['nama_bahan' => 'Labu siam',      'kode_lot' => 'LBU-01', 'kategori' => 'sayur', 'stok_kg' => 60.00,  'is_utama' => false, 'exp_days' => 5,   'supplier' => 'Kelompok Tani Enrekang'],
            ['nama_bahan' => 'Kacang panjang', 'kode_lot' => 'KCP-01', 'kategori' => 'sayur', 'stok_kg' => 55.00,  'is_utama' => false, 'exp_days' => 3,   'supplier' => 'Pasar Lakessi Parepare'],
            ['nama_bahan' => 'Jagung manis',   'kode_lot' => 'JGG-01', 'kategori' => 'sayur', 'stok_kg' => 50.00,  'is_utama' => false, 'exp_days' => 5,   'supplier' => 'Kelompok Tani Enrekang'],
            ['nama_bahan' => 'Semangka',       'kode_lot' => 'SMK-01', 'kategori' => 'buah',  'stok_kg' => 140.00, 'is_utama' => false, 'exp_days' => 5,   'supplier' => 'Pasar Lakessi Parepare'],
            ['nama_bahan' => 'Melon',          'kode_lot' => 'MLN-01', 'kategori' => 'buah',  'stok_kg' => 130.00, 'is_utama' => false, 'exp_days' => 5,   'supplier' => 'Pasar Lakessi Parepare'],
            ['nama_bahan' => 'Pisang mas',     'kode_lot' => 'PSG-01', 'kategori' => 'buah',  'stok_kg' => 125.00, 'is_utama' => false, 'exp_days' => 4,   'supplier' => 'Pasar Lakessi Parepare'],
            ['nama_bahan' => 'Apel hijau',     'kode_lot' => 'APL-01', 'kategori' => 'buah',  'stok_kg' => 120.00, 'is_utama' => false, 'exp_days' => 7,   'supplier' => 'CV Buah Segar Sulawesi'],
        ];

        $bbCreated = [];
        foreach ($bahanBakuData as $bb) {
            $bbCreated[$bb['kode_lot']] = BahanBaku::updateOrCreate(
                ['kode_lot' => $bb['kode_lot']],
                [
                    'nama_bahan' => $bb['nama_bahan'],
                    'kategori' => $bb['kategori'],
                    'stok_kg' => $bb['stok_kg'],
                    'satuan' => 'kg',
                    'is_utama' => $bb['is_utama'],
                    'tanggal_masuk' => Carbon::now()->subDay()->setTime(15, 0),
                    'tanggal_kedaluwarsa' => Carbon::now()->addDays($bb['exp_days'])->setTime(18, 0),
                    'supplier' => $bb['supplier'],
                ]
            );
        }

        // 5. Data 20 Menu Real (1 Bulan Terakhir = 4 Minggu Kerja, Senin–Jumat) sesuai Excel Oktober & November
        $currentMonday = Carbon::today()->startOfWeek(Carbon::MONDAY);

        // Format: [weeksAgo, dayOffset(0=Mon..4=Fri), nama_menu, kecil[E,P,L,KH,S], besar[E,P,L,KH,S], komposisi[laukLot,laukNama,nabatiLot,nabatiNama,sayurLot,sayurNama,buahLot,buahNama], delayProfile]
        $menuSpecs = [
            // --- MINGGU 1 (3 minggu lalu, ref 19–23 Oktober) ---
            [3, 0, 'Nasi Putih, Ayam Goreng Serundeng & Tahu Goreng Ketumbar',
                [670.87, 24.36, 42.86, 49.15, 1.61], [873.75, 30.83, 50.71, 76.76, 2.48],
                ['AYM-01', 'Ayam Goreng Serundeng', 'THU-01', 'Tahu Goreng Ketumbar', 'KOL-01', 'Tumis Kol + Wortel', 'SMK-01', 'Semangka'],
                'tepat'],
            [3, 1, 'Nasi Putih, Telur Ceplok Bumbu Bali & Tempe Orek Kemangi',
                [613.68, 24.34, 29.70, 54.56, 2.43], [815.40, 26.78, 39.20, 82.60, 1.65],
                ['TLR-01', 'Telur Ceplok Bumbu Bali', 'TMP-01', 'Tempe Orek Kemangi', 'LBU-01', 'Tumis Labu Siam', 'PSG-01', 'Susu & Buah'],
                'tepat'],
            [3, 2, 'Nasi Putih, Ayam Masak Opor & Orek Tahu',
                [700.77, 26.47, 45.61, 48.14, 1.73], [931.26, 35.85, 54.13, 78.70, 3.98],
                ['AYM-01', 'Ayam Masak Opor', 'THU-01', 'Orek Tahu', 'KCP-01', 'Tumis Kacang Panjang', 'MLN-01', 'Melon'],
                'terlambat_kemas'],
            [3, 3, 'Nasi Putih, Gore Gore Daging & Tahu Balado',
                [598.13, 20.65, 25.21, 67.39, 1.52], [798.54, 20.65, 30.95, 103.18, 2.39],
                ['SPI-01', 'Gore Gore Daging', 'THU-01', 'Tahu Balado', 'KOL-01', 'Tumis Kol', 'PSG-01', 'Pisang Mas'],
                'tepat'],
            [3, 4, 'Nasi Putih, Ikan Bandeng Goreng Tepung Krispy & Tempe Orek Kemangi',
                [824.93, 24.66, 57.95, 70.42, 1.30], [1117.32, 28.52, 72.96, 108.10, 2.52],
                ['BDG-01', 'Ikan Bandeng Goreng Tepung Krispy', 'TMP-01', 'Tempe Orek Kemangi', 'SWI-01', 'Tumis Sawi Hijau + Wortel', 'SMK-01', 'Semangka'],
                'terlambat_antar'],

            // --- MINGGU 2 (2 minggu lalu, ref 26–30 Oktober) ---
            [2, 0, 'Nasi Putih, Ayam Bakar Bumbu Bali & Tahu Goreng Crispy',
                [694.46, 25.98, 45.30, 48.07, 1.30], [889.56, 31.87, 52.56, 75.81, 2.13],
                ['AYM-01', 'Ayam Bakar Bumbu Bali', 'THU-01', 'Tahu Goreng Crispy', 'KCP-01', 'Tumis Kacang Panjang + Wortel', 'SMK-01', 'Semangka'],
                'tepat'],
            [2, 1, 'Nasi Putih, Ikan Goreng Tepung & Oseng Oseng Tempe',
                [632.05, 25.92, 34.51, 51.46, 1.81], [802.81, 30.36, 40.79, 81.40, 2.68],
                ['BDG-01', 'Ikan Goreng Tepung', 'TMP-01', 'Oseng Oseng Tempe', 'KOL-01', 'Tumis Kol + Wortel', 'MLN-01', 'Melon'],
                'tepat'],
            [2, 2, 'Nasi Putih, Daging Rendang & Tahu Kremes',
                [624.32, 28.77, 31.99, 58.87, 2.05], [992.55, 30.80, 55.99, 96.41, 4.31],
                ['SPI-01', 'Daging Rendang', 'THU-01', 'Tahu Kremes', 'KCP-01', 'Tumis Kacang Panjang', 'PSG-01', 'Pisang'],
                'tepat'],
            [2, 3, 'Nasi Putih, Ayam Goreng Lengkuas & Oseng Oseng Tempe',
                [704.78, 15.47, 45.40, 48.81, 1.38], [819.38, 47.43, 26.46, 93.52, 2.44],
                ['AYM-01', 'Ayam Goreng Lengkuas', 'TMP-01', 'Oseng Oseng Tempe', 'SWI-01', 'Tumis Sawi Hijau + Wortel', 'SMK-01', 'Semangka'],
                'terlambat_olah'],
            [2, 4, 'Nasi Putih, Telur Saos Black Pepper & Tahu Goreng Ketumbar',
                [741.25, 18.10, 48.16, 67.97, 3.99], [944.01, 21.98, 58.86, 91.45, 4.06],
                ['TLR-01', 'Telur Saos Black Pepper', 'THU-01', 'Tahu Goreng Ketumbar', 'SWI-01', 'Cah Sawi Hijau', 'PSG-01', 'Pisang Mas'],
                'tepat'],

            // --- MINGGU 3 (1 minggu lalu, ref 2–6 November) ---
            [1, 0, 'Nasi Putih, Ayam Kentucky & Oseng Tahu',
                [635.32, 22.83, 38.51, 51.81, 1.47], [833.86, 29.24, 46.54, 77.99, 2.24],
                ['AYM-01', 'Ayam Kentucky', 'THU-01', 'Oseng Tahu', 'KOL-01', 'Tumis Kol + Jagung', 'APL-01', 'Apel Hijau'],
                'tepat'],
            [1, 1, 'Nasi Putih, Ikan Dori Katsu Saos Mentai & Tahu Goreng',
                [514.33, 24.00, 23.68, 46.35, 1.19], [697.79, 31.02, 31.09, 75.69, 1.74],
                ['DRI-01', 'Ikan Dori Katsu Saos Mentai', 'THU-01', 'Tahu Goreng', 'KOL-01', 'Tumis Kol + Wortel', 'MLN-01', 'Melon / Semangka'],
                'tepat'],
            [1, 2, 'Nasi Putih, Daging Sapi Lada Hitam & Tempe Mendoan',
                [567.58, 28.39, 26.10, 57.66, 2.05], [924.50, 60.78, 36.96, 91.53, 3.73],
                ['SPI-01', 'Daging Sapi Lada Hitam', 'TMP-01', 'Tempe Mendoan', 'KOL-01', 'Tumis Kol', 'MLN-01', 'Melon'],
                'tepat'],
            [1, 3, 'Nasi Putih, Ayam Goreng Kecap & Tahu Goreng Tepung',
                [680.22, 15.47, 40.31, 58.74, 3.18], [843.95, 15.47, 46.16, 83.79, 3.59],
                ['AYM-01', 'Ayam Goreng Kecap', 'THU-01', 'Tahu Goreng Tepung', 'SWI-01', 'Tumis Sawi Hijau + Wortel', 'APL-01', 'Apel Hijau'],
                'tepat'],
            [1, 4, 'Nasi Putih, Telur Ceplok Sambal Goreng & Tahu Goreng Ketumbar',
                [758.93, 18.10, 50.16, 67.97, 3.99], [957.27, 21.98, 60.36, 91.45, 4.06],
                ['TLR-01', 'Telur Ceplok Sambal Goreng', 'THU-01', 'Tahu Goreng Ketumbar', 'SWI-01', 'Cah Sawi Hijau', 'PSG-01', 'Pisang Mas'],
                'tepat'],

            // --- MINGGU 4 (Minggu ini, ref 9–13 November) ---
            [0, 0, 'Nasi Putih, Opor Ayam & Tahu Goreng',
                [726.54, 26.82, 45.79, 54.89, 3.00], [963.97, 35.53, 54.72, 87.51, 4.71],
                ['AYM-01', 'Opor Ayam', 'THU-01', 'Tahu Goreng', 'KOL-01', 'Tumis Kol + Jagung', 'MLN-01', 'Melon'],
                'tepat'],
            [0, 1, 'Nasi Putih, Ikan Dori Krispy & Semur Tahu',
                [526.32, 24.87, 24.08, 46.88, 1.20], [719.07, 33.28, 32.08, 77.02, 1.76],
                ['DRI-01', 'Ikan Dori Krispy', 'THU-01', 'Semur Tahu', 'KOL-01', 'Tumis Kol + Wortel', 'SMK-01', 'Melon / Semangka'],
                'tepat'],
            [0, 2, 'Nasi Putih, Daging Sapi Teriyaki & Tahu Goreng',
                [516.28, 29.30, 20.81, 55.39, 1.94], [802.29, 28.94, 40.29, 84.44, 2.89],
                ['SPI-01', 'Daging Sapi Teriyaki', 'THU-01', 'Tahu Goreng', 'KOL-01', 'Tumis Kol', 'SMK-01', 'Semangka'],
                'tepat'],
            [0, 3, 'Nasi Putih, Ayam Goreng Asam Manis & Tahu Goreng Tepung',
                [732.62, 15.47, 46.75, 55.47, 2.86], [953.67, 15.47, 56.06, 84.67, 4.54],
                ['AYM-01', 'Ayam Goreng Asam Manis', 'THU-01', 'Tahu Goreng Tepung', 'SWI-01', 'Tumis Sawi Hijau + Wortel', 'MLN-01', 'Melon'],
                'tepat'],
            [0, 4, 'Nasi Putih, Telur Ceplok & Tahu Goreng Ketumbar',
                [756.96, 18.05, 50.15, 67.57, 3.97], [970.53, 21.98, 61.86, 91.45, 4.06],
                ['TLR-01', 'Telur Ceplok', 'THU-01', 'Tahu Goreng Ketumbar', 'SWI-01', 'Cah Sawi Hijau', 'PSG-01', 'Pisang Mas'],
                'tepat'],
        ];

        $kpiService = app(KpiService::class);
        $latestMenu = null;
        $latestAlurDistribusi = null;
        $latestDate = null;

        foreach ($menuSpecs as $spec) {
            [$weeksAgo, $dayOffset, $namaMenu, $gKecil, $gBesar, $komp, $profile] = $spec;
            $tgl = $currentMonday->copy()->subWeeks($weeksAgo)->addDays($dayOffset);

            $menu = Menu::updateOrCreate(
                ['nama_menu' => $namaMenu, 'tanggal_penyajian' => $tgl->toDateString()],
                [
                    'jenis_makanan' => 'Makanan lengkap',
                    'ukuran_porsi_gram' => 450,
                    'ukuran_porsi_besar_gram' => 450,
                    'ukuran_porsi_kecil_gram' => 300,
                    'jumlah_porsi_rencana' => $totalPm,
                    'porsi_besar_rencana' => $totalBesar,
                    'porsi_kecil_rencana' => $totalKecil,
                    'energi_kecil_kkal' => $gKecil[0],
                    'protein_kecil_g' => $gKecil[1],
                    'lemak_kecil_g' => $gKecil[2],
                    'karbohidrat_kecil_g' => $gKecil[3],
                    'serat_kecil_g' => $gKecil[4],
                    'energi_besar_kkal' => $gBesar[0],
                    'protein_besar_g' => $gBesar[1],
                    'lemak_besar_g' => $gBesar[2],
                    'karbohidrat_besar_g' => $gBesar[3],
                    'serat_besar_g' => $gBesar[4],
                    'status' => 'terpublikasi',
                    'is_published' => true,
                    'kelompok_penerima_id' => $smpn2->id,
                ]
            );

            // Komposisi 5 komponen per menu (Nasi + Lauk Hewani + Lauk Nabati + Sayur + Buah)
            [$laukLot, $laukNama, $nabatiLot, $nabatiNama, $sayurLot, $sayurNama, $buahLot, $buahNama] = $komp;
            $komposisiRows = [
                ['lot' => 'BRS-01',  'qty' => 240.0, 'komponen' => 'Nasi Putih', 'besar' => 100.0, 'kecil' => 70.0],
                ['lot' => $laukLot,  'qty' => 145.0, 'komponen' => $laukNama,    'besar' => 65.0,  'kecil' => 45.0],
                ['lot' => $nabatiLot,'qty' => 85.0,  'komponen' => $nabatiNama,  'besar' => 40.0,  'kecil' => 30.0],
                ['lot' => $sayurLot, 'qty' => 65.0,  'komponen' => $sayurNama,   'besar' => 50.0,  'kecil' => 35.0],
                ['lot' => $buahLot,  'qty' => 115.0, 'komponen' => $buahNama,    'besar' => 70.0,  'kecil' => 50.0],
            ];
            foreach ($komposisiRows as $kr) {
                MenuBahan::updateOrCreate(
                    ['menu_id' => $menu->id, 'bahan_baku_id' => $bbCreated[$kr['lot']]->id],
                    [
                        'jumlah_batch' => $kr['qty'],
                        'satuan' => 'kg',
                        'komponen' => $kr['komponen'],
                        'berat_per_sajian_gram' => $kr['besar'],
                        'berat_porsi_besar_gram' => $kr['besar'],
                        'berat_porsi_kecil_gram' => $kr['kecil'],
                    ]
                );
            }

            // Rencana Jadwal Produksi (untuk minggu ini & minggu lalu)
            if ($weeksAgo <= 1) {
                $jadwals = [
                    ['tahap' => 'Olah · Nasi Putih',        'kel' => $smpn2->id,      'mulai' => '02:00:00', 'selesai' => '04:30:00', 'petugas' => 'Tim Olah Nasi',   'target' => '07:50:00'],
                    ['tahap' => 'Olah · ' . $laukNama,      'kel' => $sdn19->id,      'mulai' => '02:30:00', 'selesai' => '05:15:00', 'petugas' => 'Tim Olah Lauk',   'target' => '07:50:00'],
                    ['tahap' => 'Pemorsian & Pengemasan',   'kel' => $sdn2->id,       'mulai' => '05:30:00', 'selesai' => '06:50:00', 'petugas' => 'Tim Kemas SPPG',  'target' => '07:50:00'],
                    ['tahap' => 'Distribusi · Armada SPPG', 'kel' => $flamboyan1->id, 'mulai' => '07:00:00', 'selesai' => '07:55:00', 'petugas' => 'Dedi (Armada 1)', 'target' => '07:55:00'],
                ];
                foreach ($jadwals as $jdw) {
                    JadwalProduksi::updateOrCreate(
                        ['menu_id' => $menu->id, 'batch_no' => 'Tahap 1', 'tahap' => $jdw['tahap']],
                        [
                            'kelompok_penerima_id' => $jdw['kel'],
                            'tanggal' => $tgl->toDateString(),
                            'waktu_mulai_rencana' => $jdw['mulai'],
                            'waktu_selesai_rencana' => $jdw['selesai'],
                            'petugas_rencana' => $jdw['petugas'],
                            'porsi_target' => $totalPm,
                            'target_tiba' => $jdw['target'],
                            'status' => 'Selesai',
                        ]
                    );
                }
            }

            // Alur Operasional Dapur (4 tahap lengkap untuk perhitungan KPI Mingguan 1 bulan terakhir)
            $stOlah = $profile === 'terlambat_olah' ? 'terlambat' : 'selesai';
            $stKemas = $profile === 'terlambat_kemas' ? 'terlambat' : 'selesai';
            $stAntar = $profile === 'terlambat_antar' ? 'terlambat' : 'selesai';

            $selesaiOlahH = $stOlah === 'terlambat' ? 5 : 5;
            $selesaiOlahM = $stOlah === 'terlambat' ? 35 : 15;
            $selesaiKemasH = $stKemas === 'terlambat' ? 7 : 6;
            $selesaiKemasM = $stKemas === 'terlambat' ? 10 : 45;
            $selesaiAntarH = $stAntar === 'terlambat' ? 8 : 7;
            $selesaiAntarM = $stAntar === 'terlambat' ? 20 : 50;
            $porsiKemas = $profile === 'terlambat_kemas' ? ($totalPm - 35) : $totalPm;

            AlurOperasional::updateOrCreate(
                ['menu_id' => $menu->id, 'batch_no' => 'Tahap 1', 'tahap' => 'terima_bahan'],
                [
                    'tanggal' => $tgl->toDateString(),
                    'waktu_mulai_aktual' => $tgl->copy()->setTime(1, 30),
                    'waktu_selesai_aktual' => $tgl->copy()->setTime(2, 0),
                    'petugas_aktual' => 'Rudi · Tim Bahan',
                    'status_tahap' => 'selesai',
                    'porsi_terkemas' => $totalPm,
                    'catatan_kendala' => 'Bahan diterima segar sesuai cek mutu SPPG Ujung Lare.',
                ]
            );

            AlurOperasional::updateOrCreate(
                ['menu_id' => $menu->id, 'batch_no' => 'Tahap 1', 'tahap' => 'pengolahan'],
                [
                    'tanggal' => $tgl->toDateString(),
                    'waktu_mulai_aktual' => $tgl->copy()->setTime(2, 15),
                    'waktu_selesai_aktual' => $tgl->copy()->setTime($selesaiOlahH, $selesaiOlahM),
                    'petugas_aktual' => 'Budi · Tim Olah',
                    'status_tahap' => $stOlah,
                    'porsi_terkemas' => $totalPm,
                    'waktu_matang_nasi' => $tgl->copy()->setTime(4, 30),
                    'waktu_matang_lauk' => $tgl->copy()->setTime($selesaiOlahH, $selesaiOlahM),
                    'waktu_matang_sayur' => $tgl->copy()->setTime(5, 10),
                    'waktu_matang_terakhir' => $tgl->copy()->setTime($selesaiOlahH, $selesaiOlahM),
                ]
            );

            AlurOperasional::updateOrCreate(
                ['menu_id' => $menu->id, 'batch_no' => 'Tahap 1', 'tahap' => 'pengemasan'],
                [
                    'tanggal' => $tgl->toDateString(),
                    'waktu_mulai_aktual' => $tgl->copy()->setTime(5, 30),
                    'waktu_selesai_aktual' => $tgl->copy()->setTime($selesaiKemasH, $selesaiKemasM),
                    'petugas_aktual' => 'Sari · Tim Kemas',
                    'status_tahap' => $stKemas,
                    'porsi_terkemas' => $porsiKemas,
                    'catatan_kendala' => "Terkemas {$totalBesar} Porsi Besar dan {$totalKecil} Porsi Kecil (+ 40 sampel).",
                    'waktu_matang_terakhir' => $tgl->copy()->setTime($selesaiOlahH, $selesaiOlahM),
                ]
            );

            $alurDist = AlurOperasional::updateOrCreate(
                ['menu_id' => $menu->id, 'batch_no' => 'Tahap 1', 'tahap' => 'pengantaran'],
                [
                    'tanggal' => $tgl->toDateString(),
                    'waktu_mulai_aktual' => $tgl->copy()->setTime(7, 0),
                    'waktu_selesai_aktual' => $tgl->copy()->setTime($selesaiAntarH, $selesaiAntarM),
                    'petugas_aktual' => 'Dedi · Armada 1',
                    'status_tahap' => $stAntar,
                    'porsi_terkemas' => $porsiKemas,
                    'waktu_matang_terakhir' => $tgl->copy()->setTime($selesaiOlahH, $selesaiOlahM),
                ]
            );

            // Hitung KPI otomatis dari KpiService agar selaras 100% dengan rumus sistem
            $kpi = $kpiService->hitungKpi($menu, 'Tahap 1', $smpn2->id);
            if ($kpi) {
                $kpi->update([
                    'tanggal' => $tgl->toDateString(),
                    'kelas_prediksi' => $profile === 'tepat' ? 'Layak' : 'Perlu Pengawasan',
                    'probabilitas_risiko' => $profile === 'tepat' ? 11.50 : 28.40,
                    'keterangan_keputusan' => $profile === 'tepat'
                        ? 'Seluruh tahapan selesai tepat waktu di bawah batas konsumsi aman 4 jam untuk 2.751 PM.'
                        : 'Terdapat keterlambatan ringan pada satu tahap, namun masih di bawah batas aman konsumsi 4 jam.',
                ]);
            }

            $latestMenu = $menu;
            $latestAlurDistribusi = $alurDist;
            $latestDate = $tgl;
        }

        // 6. Titik Pengantaran Utama pada Menu Terbaru (Sekolah & Posyandu)
        if ($latestAlurDistribusi && $latestDate) {
            $titikSampel = [
                [$smpn2, 'Dedi (Armada 1)', 'Ibu Kartini', 7, 25],
                [$sdn19, 'Dedi (Armada 1)', 'Pak Herman', 7, 32],
                [$sdn2, 'Arif (Armada 2)', 'Ibu Nurhayati', 7, 38],
                [$sdn38, 'Arif (Armada 2)', 'Ibu Rahma', 7, 42],
                [$flamboyan1, 'Hendra (Armada 3)', 'Kader Posyandu', 7, 48],
            ];
            foreach ($titikSampel as [$kel, $kurir, $penerima, $jamTiba, $menitTiba]) {
                PengantaranTitik::updateOrCreate(
                    [
                        'alur_operasional_id' => $latestAlurDistribusi->id,
                        'kelompok_penerima_id' => $kel->id,
                    ],
                    [
                        'petugas_antar' => $kurir,
                        'petugas_penerima' => $penerima,
                        'porsi_dikirim' => $kel->jumlah_penerima,
                        'porsi_besar_dikirim' => $kel->penerima_porsi_besar,
                        'porsi_kecil_dikirim' => $kel->penerima_porsi_kecil,
                        'waktu_berangkat_aktual' => $latestDate->copy()->setTime(7, 0),
                        'waktu_tiba_aktual' => $latestDate->copy()->setTime($jamTiba, $menitTiba),
                        'status_antar' => 'Diterima',
                    ]
                );
            }
        }
    }
}
