<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User;
        $user ->name ="jojo";
        $user -> email ="jojosaputra0102@gmail.com";
        $user -> password = bcrypt("jojo123");
        $user ->phone = "123456789";
        $user ->alamat = "Yogyakarta";
        $user ->role = "admin";
        $user->save();
    }
}
