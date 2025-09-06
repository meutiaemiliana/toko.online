<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create(
            [
                'nama' => 'mutia',
                'email' => 'php ',
                'role' => '1',
                'status' => 1,
                'hp' => '0812345678901',
                'password' => bcrypt('password'),
            ]
        );
        User::create([
            'nama' => 'deaa',
            'email' => 'deaaa@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'nama' => 'rizky',
            'email' => 'rizky@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '081234567892',
            'password' => bcrypt('password'),
        ]);
        #data kategori
        Kategori::create([
            'nama_kategori' => 'Makanan',
        ]);
        Kategori::create([
            'nama_kategori' => 'Minuman',
        ]);
        Kategori::create([
            'nama_kategori' => 'Dessert',
        ]);
        
    }
}
