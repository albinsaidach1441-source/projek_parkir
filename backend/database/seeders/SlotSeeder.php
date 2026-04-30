<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SlotSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {
            DB::table('slots')->insert([
                'nomor_slot' => 'A' . $i,
                'lokasi' => 'Gedung A',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}