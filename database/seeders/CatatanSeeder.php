<?php

namespace Database\Seeders;

use App\Imports\CatatanImport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;

class CatatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Excel::import(
            new CatatanImport,
            public_path('docs/Catatan Khusus.xlsx')
        );
    }
}
