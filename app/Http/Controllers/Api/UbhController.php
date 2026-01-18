<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ubh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class UbhController extends Controller
{
    /**
     * VIEW
     */
    public function index()
    {
        return view('ubh.index');
    }

    /**
     * SERVER SIDE DATATABLES
     */
    public function datatable(Request $request)
{
    $query = DB::table('CRUD_ORACLE.UBH')
        ->leftJoin('CRUD_ORACLE.DPA', 'UBH.DPID', '=', 'DPA.DPID')
        ->select(
            'UBH.*',

            // FLAG PERBEDAAN
            DB::raw("
                CASE WHEN TRIM(UBH.NIK) != TRIM(DPA.NIK) THEN 1 ELSE 0 END AS diff_nik
            "),
            DB::raw("
                CASE WHEN TRIM(UBH.NKK) != TRIM(DPA.NKK) THEN 1 ELSE 0 END AS diff_nkk
            "),
            DB::raw("
                CASE WHEN TRIM(UBH.NAMA) != TRIM(DPA.NAMA) THEN 1 ELSE 0 END AS diff_nama
            "),
            DB::raw("
                CASE WHEN TRIM(UBH.ALAMAT) != TRIM(DPA.ALAMAT) THEN 1 ELSE 0 END AS diff_alamat
            "),
            DB::raw("
                CASE WHEN TRIM(UBH.STATUS) != TRIM(DPA.STATUS) THEN 1 ELSE 0 END AS diff_status
            "),
            DB::raw("
                CASE WHEN TRIM(UBH.KELAMIN) != TRIM(DPA.KELAMIN) THEN 1 ELSE 0 END AS diff_kelamin
            "),
            DB::raw("
                CASE WHEN TRIM(UBH.TEMPAT_LAHIR) != TRIM(DPA.TEMPAT_LAHIR) THEN 1 ELSE 0 END AS diff_tempat_lahir
            ")
        );

    return DataTables::of($query)

        // ID BARIS
        ->setRowId(fn ($row) => 'row_'.$row->dpid)

        // 🟨 WARNA BARIS
        ->setRowClass(function ($row) {
            $status = strtoupper(trim($row->status ?? ''));

            if (in_array($status, ['TMS','DELETE'])) {
                return 'row-tms';
            }

            if (
                $row->diff_nik ||
                $row->diff_nkk ||
                $row->diff_nama ||
                $row->diff_alamat ||
                $row->diff_status 
            ) {
                return 'row-diff';
            }

            return '';
        })

       // 🟦 CELL (TEXT SAJA)
        ->editColumn('nik', function ($row) {
            return "<span class='editable' data-id='$row->dpid' data-field='nik'>$row->nik</span>";
        })
        ->editColumn('nkk', function ($row) {
            return "<span class='editable' data-id='$row->dpid' data-field='nkk'>$row->nkk</span>";
        })
        ->editColumn('nama', function ($row) {
            return "<span class='editable' data-id='$row->dpid' data-field='nama'>$row->nama</span>";
        })
        ->editColumn('alamat', function ($row) {
            return "<span class='editable' data-id='$row->dpid' data-field='alamat'>$row->alamat</span>";
        })
        ->editColumn('status', function ($row) {
            return "<span class='editable' data-id='$row->dpid' data-field='status'>$row->status</span>";
        })

        ->rawColumns(['nik','nkk','nama','alamat','status'])

        ->make(true);
}

    /**
     * INLINE UPDATE
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'field' => 'required|string',
            'value' => 'nullable|string',
        ]);

        $field = strtolower(trim($request->field));
        $value = trim(strip_tags($request->value));

        // WHITELIST FIELD
        $allowed = [
            'nkk','nik','nama','tempat_lahir',
            'kelamin','sts_kawin','alamat','status'
        ];

        if (!in_array($field, $allowed)) {
            return response()->json([
                'success' => false,
                'message' => 'Field tidak diizinkan'
            ], 403);
        }

        // UPDATE DATA
        DB::table('CRUD_ORACLE.UBH')
            ->where('dpid', $id)
            ->update([$field => $value]);

        // AUTO STATUS → UBAH
        if ($field !== 'status') {
            DB::table('CRUD_ORACLE.UBH')
                ->where('dpid', $id)
                ->whereIn(DB::raw('LOWER(status)'), ['aktif', 'baru'])
                ->update([
                    'status' => 'ubah',
                    'keterangan' => 'U',
                ]);
        }

        return response()->json(['success' => true]);
    }
}
