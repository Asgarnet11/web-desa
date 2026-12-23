<?php

namespace Database\Seeders;

use App\Enums\TipeWilayah;
use App\Models\Wilayah;
use App\Services\StatistikService;
use Illuminate\Database\Seeder;

class WilayahContohSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Provinsi
        $provinsi = Wilayah::firstOrCreate(
            ['kode' => '74'],
            [
                'tipe' => TipeWilayah::Provinsi,
                'nama' => 'Sulawesi Tenggara',
                'lat' => -3.998500,
                'lng' => 122.512900,
            ]
        );

        // 2. Kabupaten Konawe Selatan
        $kabupaten = Wilayah::firstOrCreate(
            ['kode' => '74.05'],
            [
                'parent_id' => $provinsi->id,
                'tipe' => TipeWilayah::KabupatenKota,
                'nama' => 'Kabupaten Konawe Selatan',
                'lat' => -4.242000,
                'lng' => 122.460000,
                'luas' => 4237.74,
            ]
        );

        // 3. Kecamatan Konda
        $kecamatan = Wilayah::firstOrCreate(
            ['kode' => '74.05.07'],
            [
                'parent_id' => $kabupaten->id,
                'tipe' => TipeWilayah::Kecamatan,
                'nama' => 'Konda',
                'lat' => -4.124400,
                'lng' => 122.440300,
                'luas' => 132.50,
            ]
        );

        // 4. Kelurahan Konda (batas poligon resmi Kecamatan_Konda-KEL_DESA.geojson)
        $boundaryData = json_decode(
            (string) file_get_contents(database_path('seeders/data/kelurahan_konda_boundaries.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $kelurahan = Wilayah::updateOrCreate(
            ['kode' => '74.05.07.1001'],
            [
                'parent_id' => $kecamatan->id,
                'tipe' => TipeWilayah::Kelurahan,
                'nama' => 'Konda',
                'luas' => $boundaryData['luas'],
                'lat' => -4.096720,
                'lng' => 122.455370,
                'batas' => $boundaryData['batas'],
            ]
        );

        // 5. 7 RW dengan partisi poligon riil di dalam batas Kelurahan Konda
        foreach ($boundaryData['rws'] as $def) {
            $rw = Wilayah::updateOrCreate(
                ['kode' => "74.05.07.1001.RW{$def['num']}"],
                [
                    'parent_id' => $kelurahan->id,
                    'tipe' => TipeWilayah::RW,
                    'nama' => "RW {$def['num']}",
                    'luas' => $def['luas'],
                    'lat' => $def['lat'],
                    'lng' => $def['lng'],
                    'batas' => $def['batas'],
                ]
            );

            // 6. 2 RT per RW
            foreach (['01' => -0.0004, '02' => 0.0004] as $rtNum => $offset) {
                Wilayah::firstOrCreate(
                    ['kode' => "74.05.07.1001.RW{$def['num']}.RT{$rtNum}"],
                    [
                        'parent_id' => $rw->id,
                        'tipe' => TipeWilayah::RT,
                        'nama' => "RT {$rtNum}",
                        'lat' => $def['lat'] + $offset,
                        'lng' => $def['lng'] + $offset,
                    ]
                );
            }
        }

        app(StatistikService::class)->clearCache($kelurahan->id);
    }
}
