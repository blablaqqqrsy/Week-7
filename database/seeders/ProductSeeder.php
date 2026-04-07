<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'jesi',
                'details' => 'manusia keren yang tangguh dan ambis',
                'price' => 100.25,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 2
            ],
            [
                'name' => 'kesi',
                'details' => 'manusia tidak jelas gendernya',
                'price' => 40.25,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 3
            ],
            [
                'name' => 'gebi',
                'details' => 'manusia alien luar negeri',
                'price' => 90.25,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 1
            ],
            [
                'name' => 'evelin',
                'details' => 'manusia telat masuk kelas terakhir-terakhir',
                'price' => 120.45,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 8
            ],
            [
                'name' => 'opet',
                'details' => 'manusia yang bukan manusia tapi sugar glider',
                'price' => 10.00,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 30
            ],
            [
                'name' => 'neta',
                'details' => 'manusia yang sudah memasakkan saya makanan luar biasa selama saya kuliah',
                'price' => 150.10,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 2
            ],
            [
                'name' => 'matcha',
                'details' => 'manusia yang berupa minuman yang sangat enak',
                'price' => 110.90,
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 13
            ],
            [
                'name' => 'panda',
                'details' => 'manusia yang berasal dari china',
                'price' => 500.75,
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 4
            ],
            [
                'name' => 'pak sat',
                'details' => 'manusia yang dosen yang sudah mengajarkan laravel ini',
                'price' => 230.0,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 3
            ],
            [
                'name' => 'veni',
                'details' => 'manusia yang cantik biutipul rajin menabung',
                'price' => 50.34,
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'stock' => 1
            ],
        ]);
    }
}
