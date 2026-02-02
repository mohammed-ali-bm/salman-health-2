<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Scanner;
use Illuminate\Support\Facades\Hash;

class ScannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Scanner::create([
            'name' => 'حساب محضر تجريبي',
            'email' => 'scanner@salman.com',
            'username' => 'scanner',
            'password' => Hash::make('123456'),
        ]);
    }
}
