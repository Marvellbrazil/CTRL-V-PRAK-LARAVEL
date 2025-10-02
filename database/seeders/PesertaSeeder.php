<?php

namespace Database\Seeders;

use App\Models\Peserta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PesertaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Peserta::create([
            'nama' => 'Arifin Muthi',
            'umur' => 21,
            'email' => 'arif23121@gmail.com',
            'nomor_telepon' => '081234567890',
            'tanggal_lahir' => '2000-01-01',
        ]);
        Peserta::create([
            'nama' => 'Nawwaldih SXTiawan',
            'umur' => 18,
            'email' => 'nawdih23@gmail.com',
            'nomor_telepon' => '081234567891',
            'tanggal_lahir' => '2008-08-02',
        ]);
        Peserta::create([
            'nama' => 'Sri Mulyono IX',
            'umur' => 35,
            'email' => 'srimulyono99@gmail.com',
            'nomor_telepon' => '081234567892',
            'tanggal_lahir' => '2000-03-03',
        ]);
    }
}
