<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('categorias')->insert([
            [
                'nombre_categoria' => 'Alto',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_categoria' => 'Medio',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_categoria' => 'Bajo',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre_categoria' => 'Banalidad',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}