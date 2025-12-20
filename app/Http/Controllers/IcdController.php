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
            $create = Icd::create([
                'code' => $request->code,
                'name' => $request->name,
                'type' => $request->type,
                'description' => $request->description,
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
            $icd = Icd::where('id', $id)->first();
            $icd->update([
                'code' => $request->code,
                'name' => $request->name,
                'type' => $request->type,
                'description' => $request->description,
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
            $icd = Icd::where('id', $id)->first();
            $icd->delete();

            DB::commit();
            return redirect()->route('icd')->with('success', 'ICD Data sucessfully deleted');
        } catch (\Exception $e) {
            DB::rollBack();
            return $e;
        }
    }
}
