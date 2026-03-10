<?php

namespace Database\Seeders;

use App\Models\Kabupaten;
use Illuminate\Database\Seeder;

class KabupatenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => '7271', 'nama' => 'Kota Palu',                   'tipe' => 'Kota'],
            ['kode' => '7201', 'nama' => 'Kabupaten Banggai Kepulauan',  'tipe' => 'Kabupaten'],
            ['kode' => '7202', 'nama' => 'Kabupaten Banggai',            'tipe' => 'Kabupaten'],
            ['kode' => '7203', 'nama' => 'Kabupaten Morowali',           'tipe' => 'Kabupaten'],
            ['kode' => '7204', 'nama' => 'Kabupaten Poso',               'tipe' => 'Kabupaten'],
            ['kode' => '7205', 'nama' => 'Kabupaten Donggala',           'tipe' => 'Kabupaten'],
            ['kode' => '7206', 'nama' => 'Kabupaten Tolitoli',           'tipe' => 'Kabupaten'],
            ['kode' => '7207', 'nama' => 'Kabupaten Buol',               'tipe' => 'Kabupaten'],
            ['kode' => '7208', 'nama' => 'Kabupaten Parigi Moutong',     'tipe' => 'Kabupaten'],
            ['kode' => '7209', 'nama' => 'Kabupaten Tojo Una-Una',       'tipe' => 'Kabupaten'],
            ['kode' => '7210', 'nama' => 'Kabupaten Sigi',               'tipe' => 'Kabupaten'],
            ['kode' => '7211', 'nama' => 'Kabupaten Banggai Laut',       'tipe' => 'Kabupaten'],
            ['kode' => '7212', 'nama' => 'Kabupaten Morowali Utara',     'tipe' => 'Kabupaten'],
        ];

        foreach ($data as $item) {
            Kabupaten::firstOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
