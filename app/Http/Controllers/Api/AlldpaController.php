<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AlldpaController extends Controller
{
    public function index(Request $request)
    {
        $draw   = intval($request->input('draw'));
        $start  = intval($request->input('start', 0));
        $length = intval($request->input('length', 100));
        $search = $request->input('search.value');

        // TOTAL DATA (tanpa filter)
        $recordsTotal = DB::table('CRUD_ORACLE.ALLDPA')->count();

        // QUERY UTAMA
        $query = DB::table('CRUD_ORACLE.ALLDPA')
            ->orderBy('dpid');

        // SEARCH — semua kolom
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kec_id',         'like', "%{$search}%")
                  ->orWhere('kecamatan',     'like', "%{$search}%")
                  ->orWhere('kel_id',        'like', "%{$search}%")
                  ->orWhere('kelurahan',     'like', "%{$search}%")
                  ->orWhere('dpid',          'like', "%{$search}%")
                  ->orWhere('nkk',           'like', "%{$search}%")
                  ->orWhere('nik',           'like', "%{$search}%")
                  ->orWhere('nama',          'like', "%{$search}%")
                  ->orWhere('tempat_lahir',  'like', "%{$search}%")
                  ->orWhere('tanggal_lahir', 'like', "%{$search}%")
                  ->orWhere('sts_kawin',     'like', "%{$search}%")
                  ->orWhere('kelamin',       'like', "%{$search}%")
                  ->orWhere('alamat',        'like', "%{$search}%")
                  ->orWhere('rt',            'like', "%{$search}%")
                  ->orWhere('rw',            'like', "%{$search}%")
                  ->orWhere('disabilitas',   'like', "%{$search}%")
                  ->orWhere('ektp',          'like', "%{$search}%")
                  ->orWhere('keterangan',    'like', "%{$search}%")
                  ->orWhere('sumber',        'like', "%{$search}%")
                  ->orWhere('tps_id',        'like', "%{$search}%")
                  ->orWhere('tps',           'like', "%{$search}%")
                  ->orWhere('k1',            'like', "%{$search}%")
                  ->orWhere('k2',            'like', "%{$search}%")
                  ->orWhere('k3',            'like', "%{$search}%")
                  ->orWhere('updated_at',    'like', "%{$search}%")
                  ->orWhere('status',        'like', "%{$search}%")
                  ->orWhere('rank',          'like', "%{$search}%")
                  ->orWhere('tahapan_id',    'like', "%{$search}%")
                  ->orWhere('prov_asal',     'like', "%{$search}%")
                  ->orWhere('kab_asal',      'like', "%{$search}%")
                  ->orWhere('kec_asal',      'like', "%{$search}%")
                  ->orWhere('kel_asal',      'like', "%{$search}%");
            });
        }

        // TOTAL SETELAH FILTER
        $recordsFiltered = $query->count();

        // PAGINATION
        $data = $query
            ->offset($start)
            ->limit($length)
            ->get();

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
}