<?php

namespace App\Http\Controllers;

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
        $data = [
            'user' => $user
        ];
        return view('diagnosis', $data);
    }
}
