<?php

namespace Database\Seeders;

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
        DB::table('users')->insert([
            // demo 1
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'username' => 'admin',
                'profile' => null,
                'password' => Hash::make('111'), // 111
            ],
            // demo 1
            [
                'name' => 'Mehedi Hassan Jibon',
                'email' => 'mjjibon114@gmail.com',
                'username' => 'mhjibon',
                'profile' => null,
                'password' => Hash::make('111'), // 111
            ],
        ]);
    }
}
