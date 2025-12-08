<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BpjsController extends Controller
{
    public function session()
    {
        return Auth::user();
    }
    public function bpjs()
    {
        $user = $this->session();
        $data = [
            'user' => $user
        ];
        return view('diagnosis', $data);
    }
}
