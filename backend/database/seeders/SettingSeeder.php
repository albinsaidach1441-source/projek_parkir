<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            'total_slot' => 50,
            'biaya_per_jam' => 2000,
            'jam_operasional' => '07:00-17:00',
            'updated_by' => 1,
            'updated_at' => now(),
        ]);
    }
}