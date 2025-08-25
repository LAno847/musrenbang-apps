<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                'name' => 'Batu',
                'kelurahans' => [
                    'Kel. Ngaglik',
                    'Kel. Songgokerto',
                    'Kel. Sisir',
                    'Kel. Temas',
                    'Desa Pesanggrahan',
                    'Desa Oro-oro Ombo',
                    'Desa Sidomulyo',
                    'Desa Sumberejo',
                ]
            ],
            [
                'name' => 'Bumiaji',
                'kelurahans' => [
                    'Desa Bumiaji',
                    'Desa Pandanrejo',
                    'Desa Giripurno',
                    'Desa Bulukerto',
                    'Desa Sumbergondo',
                    'Desa Tulungrejo',
                    'Desa Gunungsari',
                    'Desa Punten',
                    'Desa Sumber Brantas',
                ]
            ],
            [
                'name' => 'Junrejo',
                'kelurahans' => [
                    'Desa Junrejo',
                    'Desa Mojorejo',
                    'Desa Pendem',
                    'Desa Torongrejo',
                    'Desa Beji',
                    'Desa Tlekung',
                    'Kel. Dadaprejo',
                ]
            ]
        ];

        foreach ($datas as $data) {
            $kecamatan = \App\Models\Kecamatan::create([
                'name' => $data['name'],
            ]);

            foreach ($data['kelurahans'] as $kelurahan) {
                \App\Models\Kelurahan::create([
                    'kecamatan_id' => $kecamatan->id,
                    'name' => $kelurahan,
                ]);
            }
        }
    }
}
  