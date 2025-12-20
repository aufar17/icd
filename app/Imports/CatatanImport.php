<?php

namespace App\Imports;

use App\Models\Note;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CatatanImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Note([
            'kode'     => $row['kode'],
            'kebijakan'    => $row['kebijakan'],
            'catatan' => ($row['catatan']),
        ]);
    }
}
