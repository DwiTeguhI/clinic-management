<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userid = DB::table('users')->insertGetId([
            'username' => 'superadmin',
            'email' => 'superadmin@gmail.com',
            'role' => 'superadmin',
            'password' => Hash::make('superadmin123'),
        ]);

        DB::table('staff')->insert([
            'userid' => $userid,
            'nama_lengkap' => 'Owner Chan',
            'nomor_telepon' => '082228230137',
        ]);
    }
}
