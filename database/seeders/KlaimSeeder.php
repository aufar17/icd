<?php

namespace Database\Seeders;

use App\Imports\KlaimImport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;

class KlaimSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Excel::import(
            new KlaimImport,
            public_path('docs/Pending Klaim.xlsx')
        );
    }
}
