<?php

namespace App\Imports;

use App\Models\Claim;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KlaimImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['kode'])) {
            return null; // skip baris kosong
        }

        return new Claim([
            'kode'      => trim($row['kode']),
            'diagnosis' => $row['diagnosis'] ?? null,
            'kebijakan' => $row['kebijakan'] ?? null,
            'aspek'     => $row['aspek'] ?? null,
            'catatan'   => $row['catatan'] ?? null,
        ]);
    }
}
