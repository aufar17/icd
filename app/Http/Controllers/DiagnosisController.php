<?php

namespace App\Http\Controllers;

use App\Models\Claim;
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
            'user' => $user,
        ];
        return view('diagnosis', $data);
    }

    public function search(Request $request)
    {
        $q = trim($request->query('q'));

        if (strlen($q) < 2) {
            return response()->json([
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
            ]);
        }

        $claims = Claim::query()
            ->where('kode', 'like', "%{$q}%")
            ->orderBy('kode')
            ->paginate(5);

        return response()->json($claims);
    }
}
