<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class ParfumSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_parfum' => 'Bleu de Chanel',
                'brand'       => 'Chanel',
                'harga'       => 2450000,
                'deskripsi'   => 'Aroma kayu yang segar dan sensual. Perpaduan sempurna antara citrus segar, mint, labdanum, cedar, dan cedarwood yang memberikan impresi bersih, maskulin, dan elegan.',
                'foto'        => 'bleu_de_chanel.jpg',
                'created_at'  => Time::now(),
                'updated_at'  => Time::now(),
            ],
            [
                'nama_parfum' => 'Sauvage Eau de Parfum',
                'brand'       => 'Dior',
                'harga'       => 2600000,
                'deskripsi'   => 'Wewangian oriental fujere yang intens dan misterius. Membawa kesegaran dari bergamot Calabria berpadu dengan kehangatan vanilla Papua Nugini yang meninggalkan jejak aroma karismatik.',
                'foto'        => 'dior_sauvage.jpg',
                'created_at'  => Time::now(),
                'updated_at'  => Time::now(),
            ],
            [
                'nama_parfum' => 'Black Opium',
                'brand'       => 'YSL',
                'harga'       => 2200000,
                'deskripsi'   => 'Aroma adiktif berenergi tinggi dengan kombinasi kopi hitam yang pekat, manisnya vanilla sensual, dan kelembutan white flowers. Sangat cocok untuk kesan glamor malam hari.',
                'foto'        => 'ysl_black_opium.jpg',
                'created_at'  => Time::now(),
                'updated_at'  => Time::now(),
            ]
        ];

        // Menggunakan Query Builder untuk melakukan insert batch (sekaligus)
        $this->db->table('parfum')->insertBatch($data);
    }
}