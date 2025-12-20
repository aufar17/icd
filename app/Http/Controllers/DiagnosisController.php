<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Note;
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
    public function catatan()
    {
        $user = $this->session();
        $notes = Note::orderBy('created_at', 'desc')->paginate(5);
        $data = [
            'user' => $user,
            'notes' => $notes,
        ];
        return view('catatan', $data);
    }

    public function catatanCreate(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'kebijakan' => 'required',
            'catatan' => 'required',
        ]);

        $data = [
            'kode' => $request->kode,
            'kebijakan' => $request->kebijakan,
            'catatan' => $request->catatan,
        ];

        Note::create($data);

        return redirect()->route('catatan')->with('success', 'Catatan berhasil ditambahkan');
    }
    public function catatanUpdate(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'kode' => 'required',
            'kebijakan' => 'required',
            'catatan' => 'required',
        ]);

        $data = [
            'id' => $request->id,
            'kode' => $request->kode,
            'kebijakan' => $request->kebijakan,
            'catatan' => $request->catatan,
        ];

        Note::where('id', $request->id)->update($data);

        return redirect()->route('catatan')->with('success', 'Catatan berhasil ditambahkan');
    }

    public function catatanDelete(Request $request)
    {
        Note::where('id', $request->id)->delete();

        return redirect()->route('catatan')->with('success', 'Catatan berhasil ditambahkan');
    }
}
