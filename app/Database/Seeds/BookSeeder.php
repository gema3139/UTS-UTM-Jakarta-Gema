<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang',
                'year' => '2005'
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya',
                'publisher' => 'Hasta Mitra',
                'year' => '1980'
            ]
        ];

        $this->db->table('books')->insertBatch($data);
    }
}