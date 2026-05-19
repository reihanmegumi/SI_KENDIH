<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ubh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\PemilihExport;
use Maatwebsite\Excel\Facades\Excel;

class UbhController extends Controller
{
    public function index()
    {
        return view('ubh.index');
    }

    public function datatable(Request $request)
    {
        // Menambahkan ORDER BY agar tidak error di Oracle saat paginasi
        $query = DB::table('CRUD_ORACLE.UBH')
            ->leftJoin('CRUD_ORACLE.DPA', 'UBH.DPID', '=', 'DPA.DPID')
            ->select(
                'UBH.*',
                DB::raw("CASE WHEN TRIM(UBH.KECAMATAN)     != TRIM(DPA.KECAMATAN)     THEN 1 ELSE 0 END AS diff_kecamatan"),
                DB::raw("CASE WHEN TRIM(UBH.KELURAHAN)     != TRIM(DPA.KELURAHAN)     THEN 1 ELSE 0 END AS diff_kelurahan"),
                DB::raw("CASE WHEN TRIM(UBH.NKK)           != TRIM(DPA.NKK)           THEN 1 ELSE 0 END AS diff_nkk"),
                DB::raw("CASE WHEN TRIM(UBH.NIK)           != TRIM(DPA.NIK)           THEN 1 ELSE 0 END AS diff_nik"),
                DB::raw("CASE WHEN TRIM(UBH.NAMA)          != TRIM(DPA.NAMA)          THEN 1 ELSE 0 END AS diff_nama"),
                DB::raw("CASE WHEN TRIM(UBH.TEMPAT_LAHIR)  != TRIM(DPA.TEMPAT_LAHIR)  THEN 1 ELSE 0 END AS diff_tempat_lahir"),
                DB::raw("CASE WHEN TRIM(UBH.TANGGAL_LAHIR) != TRIM(DPA.TANGGAL_LAHIR) THEN 1 ELSE 0 END AS diff_tanggal_lahir"),
                DB::raw("CASE WHEN TRIM(UBH.STS_KAWIN)     != TRIM(DPA.STS_KAWIN)     THEN 1 ELSE 0 END AS diff_sts_kawin"),
                DB::raw("CASE WHEN TRIM(UBH.KELAMIN)       != TRIM(DPA.KELAMIN)       THEN 1 ELSE 0 END AS diff_kelamin"),
                DB::raw("CASE WHEN TRIM(UBH.ALAMAT)        != TRIM(DPA.ALAMAT)        THEN 1 ELSE 0 END AS diff_alamat"),
                DB::raw("CASE WHEN TRIM(UBH.RT)            != TRIM(DPA.RT)            THEN 1 ELSE 0 END AS diff_rt"),
                DB::raw("CASE WHEN TRIM(UBH.RW)            != TRIM(DPA.RW)            THEN 1 ELSE 0 END AS diff_rw"),
                DB::raw("CASE WHEN TRIM(UBH.DISABILITAS)   != TRIM(DPA.DISABILITAS)   THEN 1 ELSE 0 END AS diff_disabilitas"),
                DB::raw("CASE WHEN TRIM(UBH.EKTP)          != TRIM(DPA.EKTP)          THEN 1 ELSE 0 END AS diff_ektp"),
                DB::raw("CASE WHEN TRIM(UBH.KETERANGAN)    != TRIM(DPA.KETERANGAN)    THEN 1 ELSE 0 END AS diff_keterangan"),
                DB::raw("CASE WHEN TRIM(UBH.SUMBER)        != TRIM(DPA.SUMBER)        THEN 1 ELSE 0 END AS diff_sumber"),
                DB::raw("CASE WHEN TRIM(UBH.TPS_ID)        != TRIM(DPA.TPS_ID)        THEN 1 ELSE 0 END AS diff_tps_id"),
                DB::raw("CASE WHEN TRIM(UBH.TPS)           != TRIM(DPA.TPS)           THEN 1 ELSE 0 END AS diff_tps"),
                DB::raw("CASE WHEN TRIM(UBH.STATUS)        != TRIM(DPA.STATUS)        THEN 1 ELSE 0 END AS diff_status"),
                DB::raw("CASE WHEN TRIM(UBH.RANK)          != TRIM(DPA.RANK)          THEN 1 ELSE 0 END AS diff_rank")
            )
            ->orderBy('UBH.DPID', 'asc'); // Perbaikan utama: Order By wajib untuk Oracle pagination

        // -- SEARCH GLOBAL --
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('UBH.kecamatan',     'like', "%{$search}%")
                  ->orWhere('UBH.kelurahan',    'like', "%{$search}%")
                  ->orWhere('UBH.dpid',         'like', "%{$search}%")
                  ->orWhere('UBH.nkk',          'like', "%{$search}%")
                  ->orWhere('UBH.nik',          'like', "%{$search}%")
                  ->orWhere('UBH.nama',         'like', "%{$search}%")
                  ->orWhere('UBH.tempat_lahir', 'like', "%{$search}%")
                  ->orWhere('UBH.tanggal_lahir','like', "%{$search}%")
                  ->orWhere('UBH.sts_kawin',    'like', "%{$search}%")
                  ->orWhere('UBH.kelamin',      'like', "%{$search}%")
                  ->orWhere('UBH.alamat',       'like', "%{$search}%")
                  ->orWhere('UBH.rt',           'like', "%{$search}%")
                  ->orWhere('UBH.rw',           'like', "%{$search}%")
                  ->orWhere('UBH.disabilitas',  'like', "%{$search}%")
                  ->orWhere('UBH.ektp',         'like', "%{$search}%")
                  ->orWhere('UBH.keterangan',   'like', "%{$search}%")
                  ->orWhere('UBH.sumber',       'like', "%{$search}%")
                  ->orWhere('UBH.tps_id',       'like', "%{$search}%")
                  ->orWhere('UBH.tps',          'like', "%{$search}%")
                  ->orWhere('UBH.updated_at',   'like', "%{$search}%")
                  ->orWhere('UBH.status',       'like', "%{$search}%")
                  ->orWhere('UBH.rank',         'like', "%{$search}%")
                  ->orWhere('UBH.tahapan_id',   'like', "%{$search}%");
            });
        }

        $editableFields = [
            'nkk', 'nik', 'nama',
            'tempat_lahir', 'tanggal_lahir', 'sts_kawin', 'kelamin',
            'alamat', 'rt', 'rw', 'disabilitas', 'ektp',
            'keterangan', 'sumber', 'tps_id', 'tps', 'status', 'rank',
        ];

        $dt = DataTables::of($query)
            ->setRowId(fn($row) => 'row_' . $row->dpid)
            ->setRowClass(function ($row) {
                $status = strtoupper(trim($row->status ?? ''));
                if (in_array($status, ['TMS', 'DELETE'])) return 'row-tms';
                $diffs = [
                    'diff_kecamatan','diff_kelurahan','diff_nkk','diff_nik',
                    'diff_nama','diff_tempat_lahir','diff_tanggal_lahir','diff_sts_kawin',
                    'diff_kelamin','diff_alamat','diff_rt','diff_rw',
                    'diff_disabilitas','diff_ektp','diff_keterangan','diff_sumber',
                    'diff_tps_id','diff_tps','diff_status','diff_rank',
                ];
                foreach ($diffs as $diff) {
                    if ($row->$diff == 1) return 'row-diff';
                }
                return '';
            });

        foreach ($editableFields as $field) {
            $dt->editColumn($field, function ($row) use ($field) {
                $value = e($row->$field ?? '');
                return "<span class='editable' data-id='{$row->dpid}' data-field='{$field}'>{$value}</span>";
            });
        }

        return $dt->rawColumns($editableFields)->make(true);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'field' => 'required|string',
            'value' => 'nullable|string',
        ]);

        $field = strtolower(trim($request->field));
        $value = trim(strip_tags($request->value));

        $allowed = [
            'nkk', 'nik', 'nama',
            'tempat_lahir', 'tanggal_lahir', 'sts_kawin', 'kelamin',
            'alamat', 'rt', 'rw', 'disabilitas', 'ektp',
            'keterangan', 'sumber', 'tps_id', 'tps', 'status', 'rank',
        ];

        if (!in_array($field, $allowed)) {
            return response()->json(['success' => false, 'message' => 'Field tidak diizinkan'], 403);
        }

        if ($field !== 'status') {
            DB::table('CRUD_ORACLE.UBH')
                ->where('dpid', $id)
                ->update([
                    $field       => $value,
                    'updated_at' => now(),
                    'status'     => DB::raw("CASE WHEN LOWER(status) IN ('aktif','baru') THEN 'ubah' ELSE status END"),
                    'keterangan' => DB::raw("CASE WHEN LOWER(status) IN ('aktif','baru') THEN 'U' ELSE keterangan END"),
                ]);
        } else {
            DB::table('CRUD_ORACLE.UBH')
                ->where('dpid', $id)
                ->update([
                    'status'     => $value,
                    'updated_at' => now(),
                ]);
        }

        $row = DB::table('CRUD_ORACLE.UBH as U')
            ->leftJoin('CRUD_ORACLE.DPA as D', 'U.DPID', '=', 'D.DPID')
            ->where('U.dpid', $id)
            ->select(
                DB::raw("TRIM(U.{$field}) AS ubh_val"),
                DB::raw("TRIM(D.{$field}) AS dpa_val")
            )
            ->first();

        $isDiff = $row && ($row->ubh_val !== $row->dpa_val);

        return response()->json([
            'success' => true,
            'diff'    => $isDiff,
        ]);
    }

    /**
     * Eksport Data UBH ke CSV dengan Delimiter #
     */
    public function exportData()
    {
        // Bersihkan buffer output untuk mencegah file korup atau tidak terunduh
        if (ob_get_contents()) ob_end_clean();
        ob_start();

        $fileName = 'Eksport_UBH_' . date('Ymd_His') . '.csv';
        
        return Excel::download(new PemilihExport, $fileName, \Maatwebsite\Excel\Excel::CSV, [
            'Content-Type' => 'text/csv',
        ]);
    }
}