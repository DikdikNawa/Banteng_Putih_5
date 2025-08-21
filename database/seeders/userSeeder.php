<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class userSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            // User untuk Admin
            [
                'id_user' => '1234567890123455', // ID unik untuk admin
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'nama' => 'Jin Kamal',
                'alamat' => 'Jl. Cagak No.3, Subang',
                'no_hp' => '0823456976546',
                'tanggal_gabung' => Carbon::now()->toDateString(),
                'foto' => 'foto_profil/el.JPG'
            ],
            
            [
                'id_user' => '1234567890123456',
                'username' => 'johndoe',
                'password' => Hash::make('password'),
                'role' => 'anggota',
                'nama' => 'Jin Kamal',
                'alamat' => 'Jl. Merdeka No.2, Bandung',
                'no_hp' => '082345678901',
                'tanggal_gabung' => Carbon::now()->toDateString(),
                'foto' => 'foto_profil/el.JPG'
            ],
            
            [
                'id_user' => '1234567890123457',
                'username' => 'janedoe',
                'password' => Hash::make('password'),
                'role' => 'anggota',
                'nama' => 'Bintang Akmal',
                'alamat' => 'Jl. Raya No.1, Jakarta',
                'no_hp' => '081234567890',
                'tanggal_gabung' => Carbon::now()->toDateString(),
                'foto' => 'foto_profil/el.JPG'
            ],
        ]);
    }
}