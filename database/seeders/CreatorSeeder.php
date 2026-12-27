<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'creator@flipplay.com'],
            [
                'username' => 'flipplay_creator',
                'password' => 'password123', // Otomatis di-hash oleh cast 'hashed'
                'role'     => 'creator',
            ]
        );
    }
}
