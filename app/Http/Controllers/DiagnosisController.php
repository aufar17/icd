<?php

namespace App\Http\Controllers;

use App\Models\Icd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiagnosisController extends Controller
{
    public function session()
    {
        return Auth::user();
    }
    public function diagnosis()
    {
        $user = $this->session();
        $diagnosis = Icd::cursor();
        $data = [
            'user' => $user,
            'diagnosis' => $diagnosis,
        ];
        return view('diagnosis', $data);
    }
}
