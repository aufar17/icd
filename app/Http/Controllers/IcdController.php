<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IcdController extends Controller
{
    public function icdCreate(Request $request)
    {
        DB::beginTransaction();

        try {
            $create = Claim::create([
                'kode' => $request->kode,
                'diagnosis' => $request->diagnosis,
                'kebijakan' => $request->kebijakan,
                'catatan' => $request->catatan,
                'aspek' => $request->aspek,
            ]);

            DB::commit();
            return redirect()->route('icd')->with('success', 'ICD Data sucessfully created');
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function icdUpdate(Request $request)
    {
        DB::beginTransaction();

        try {
            $id = $request->id;
            $icd = Claim::where('id', $id)->first();
            $icd->update([
                'kode' => $request->kode,
                'diagnosis' => $request->diagnosis,
                'kebijakan' => $request->kebijakan,
                'catatan' => $request->catatan,
                'aspek' => $request->aspek,
            ]);

            DB::commit();
            return redirect()->route('icd')->with('success', 'ICD Data sucessfully updated');
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }

    public function icdDelete(Request $request)
    {
        DB::beginTransaction();

        try {
            $id = $request->id;
            $icd = Claim::where('id', $id)->first();
            $icd->delete();

            DB::commit();
            return redirect()->route('icd')->with('success', 'ICD Data sucessfully deleted');
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }
}
