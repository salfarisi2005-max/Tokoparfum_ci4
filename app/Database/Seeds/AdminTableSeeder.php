<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class AdminTableSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nama_admin' => 'Salman Alfarisi (Owner)',
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ];

        // Memasukkan data langsung ke tabel admin
        $this->db->table('admin')->insert($data);
    }
}