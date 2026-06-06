<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fakultas = [
            [
                'name' => 'fakultas teknik',
                'dekan' => 'prof.dr.haji mamad'
            ],
            [
                'name' => 'ekonomi bisnis',
                'dekan' => 'prof. haji nuaraiman'
            ]
        ];

       Fakultas::fillAndInsert( $fakultas);
    }
}
