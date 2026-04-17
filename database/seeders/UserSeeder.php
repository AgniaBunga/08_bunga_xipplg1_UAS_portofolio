<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
public function run(): void
{
    User::create([
        'name' => 'bunga',
        'username' => 'bunga',
        'email' => 'bungaarum@gmail.com',
        'password' => bcrypt('password'),
        'photo_profile' => null,
        'short_bio' => 'Siswi PPLG yang suka UI/UX',
    ]);
}
}