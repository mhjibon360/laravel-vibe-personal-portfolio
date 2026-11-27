<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserMessageSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_messages')->insert([
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'subject' => 'Project Inquiry',
                'message' => 'Hello, I would like to discuss a potential project collaboration. Please let me know your availability.',
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'subject' => 'Feedback on Portfolio',
                'message' => 'Great work on your portfolio! I really liked the design and the projects you showcased.',
                'status' => true,
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
        ]);
    }
}
