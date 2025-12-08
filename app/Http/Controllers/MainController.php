<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function session()
    {
        return Auth::user();
    }
    public function home()
    {
        $user = $this->session();
        $data = [
            'user' => $user
        ];
        return view('home', $data);
    }
    public function icd()
    {
        $user = $this->session();
        $data = [
            'user' => $user
        ];
        return view('icd', $data);
    }
}
