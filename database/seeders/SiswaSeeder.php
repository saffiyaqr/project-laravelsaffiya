<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        {
        Siswa::create([
            'kelas_id' => '1',
            'nis' => '242510207',
            'nama_siswa' => 'Saffiya Qoisaro Rustendi',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2008-12-01',
            'alamat' => 'Pusakasari',
            'email' => 'qoisarosaffiya@gmail.com',
            'no_telepon' => '082118462776',
        ]);
    }
    }
}
