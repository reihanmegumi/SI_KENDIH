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
        $query = Ubh::select([
                'kecamatan',
                'kelurahan',
                'dpid',
                'nkk',
                'nik',
                'nama',
                'tempat_lahir',
                'tanggal_lahir',
                'sts_kawin',
                'kelamin',
                'alamat',
                'rt',
                'rw',
                'disabilitas',
                'ektp',
                'keterangan',
                'sumber',
                'tps_id',
                'tps',
                'updated_at',
                'status',
                'rank',
                'tahapan_id',
            ])
            ->whereNotIn(DB::raw('UPPER(status)'), ['TMS', 'DELETE']);

        return DataTables::of($query)

            // ID baris (penting untuk update / highlight)
            ->setRowId(fn ($row) => 'row_'.$row->dpid)

            // WARNA BARIS
            ->setRowClass(function ($row) {
                $status = strtoupper(trim($row->status ?? ''));

                if (in_array($status, ['TMS', 'DELETE'])) {
                    return 'tw-bg-red-100';
                }

                return '';
            })

            // INLINE EDIT (EXCEL STYLE)
            ->editColumn('nkk', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="nkk">'.$row->nkk.'</span>'
            )
            ->editColumn('nik', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="nik">'.$row->nik.'</span>'
            )
            ->editColumn('nama', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="nama">'.$row->nama.'</span>'
            )
            ->editColumn('tempat_lahir', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="tempat_lahir">'.$row->tempat_lahir.'</span>'
            )
            ->editColumn('kelamin', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="kelamin">'.$row->kelamin.'</span>'
            )
            ->editColumn('status_kawin', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="status_kawin">'.$row->status_kawin.'</span>'
            )
            ->editColumn('alamat', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="alamat">'.$row->alamat.'</span>'
            )
            ->editColumn('status', fn ($row) =>
                '<span class="editable" data-id="'.$row->dpid.'" data-field="status">'.$row->status.'</span>'
            )

            // KOLOM HTML
            ->rawColumns(['nkk','nik','nama','tempat_lahir','kelamin','status_kawin','alamat','status'])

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

        // 🔐 WHITELIST KOLOM
        $allowed = ['nkk', 'nik', 'nama', 'tempat_lahir', 'kelamin', 'status_kawin',  'alamat','status'];

        if (!in_array($field, $allowed)) {
            return response()->json([
                'success' => false,
                'message' => 'Field tidak diizinkan'
            ], 403);
        }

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
