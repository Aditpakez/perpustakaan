<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prodis = [
            [
                'nama_prodi' => 'pendidikan teknik',
                'nama_dekan' => 'dr. haji kubirahman',
            ],
            [
                'nama_prodi' => 'pendidikan individualisme',
                'nama_dekan' => 'dr. messi',
            ],
        ];

        foreach ($prodis as $prodi) {
            $fakultasid = Fakultas::inRandomOrder()->first()->id;

            $prodi['fakultas_id'] = $fakultasid;

            Prodi::create($prodi);
        }
    }
}
