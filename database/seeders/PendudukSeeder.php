<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penduduk;

class PendudukSeeder extends Seeder
{
    public function run(): void
    {
        Penduduk::create([
            'nama'          => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'pekerjaan'     => 'Karyawan Swasta',
            'alamat'        => 'Jakarta',
        ]);

        Penduduk::create([
            'nama'          => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'pekerjaan'     => 'Ibu Rumah Tangga',
            'alamat'        => 'Bandung',
        ]);

        Penduduk::create([
            'nama'          => 'Andi Wijaya',
            'jenis_kelamin' => 'Laki-laki',
            'pekerjaan'     => 'Wiraswasta',
            'alamat'        => 'Surabaya',
        ]);
    }
}
