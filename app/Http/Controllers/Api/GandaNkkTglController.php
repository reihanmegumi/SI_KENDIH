<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GandaNkkTglController extends Controller
{
     public function index(Request $request)
{
    $draw   = intval($request->input('draw'));
    $start  = intval($request->input('start', 0));
    $length = intval($request->input('length', 100));
    $search = $request->input('search.value');

    // TOTAL DATA
    $recordsTotal = DB::table('CRUD_ORACLE.V_GANDA_NKKTGL')->count();

    // QUERY UTAMA
    $query = DB::table('CRUD_ORACLE.V_GANDA_NKKTGL')
        ->orderBy('dpid'); // ⚠️ WAJIB UNTUK ORACLE

    // SEARCH
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('nik', 'like', "%{$search}%")
              ->orWhere('nkk', 'like', "%{$search}%")
              ->orWhere('nama', 'like', "%{$search}%");
        });
    }

    $recordsFiltered = $query->count();

    // PAGINATION
    $data = $query
        ->offset($start)
        ->limit($length)
        ->get();

    return response()->json([
        'draw' => $draw,
        'recordsTotal' => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data' => $data,
    ]);
}

}
