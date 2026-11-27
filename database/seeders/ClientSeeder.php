<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clients')->insert([
            [
                'icon' => 'fas fa-quote-left',
                'client_image' => null,
                'slug' => 'john-doe',
                'name' => 'John Doe',
                'designation' => 'CEO, Acme Inc.',
                'comment' => 'Great work! The project was delivered on time with excellent quality and communication.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => 'fas fa-quote-left',
                'client_image' => null,
                'slug' => 'jane-smith',
                'name' => 'Jane Smith',
                'designation' => 'Product Manager, TechCorp',
                'comment' => 'Very professional and skilled. I highly recommend working with them on any Laravel project.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
