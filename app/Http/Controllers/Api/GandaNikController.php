<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class GandaNikController extends Controller
{
    // Field yang bisa diedit
    private array $editableFields = [
        'kecamatan', 'kelurahan', 'nkk', 'nik', 'nama',
        'tempat_lahir', 'tanggal_lahir', 'sts_kawin', 'kelamin',
        'alamat', 'rt', 'rw', 'disabilitas', 'ektp',
        'keterangan', 'sumber', 'tps_id', 'tps',
        'status', 'rank', 'prov_asal', 'kab_asal', 'kec_asal', 'kel_asal',
    ];

    public function index(Request $request)
    {
        $query = DB::table('CRUD_ORACLE.V_GANDA_NIK');

        $dt = DataTables::of($query)
            ->setRowId(fn($row) => 'row_' . $row->dpid);

        foreach ($this->editableFields as $field) {
            $dt->editColumn($field, function ($row) use ($field) {
                $value = e($row->$field ?? '');
                return "<span class='editable' data-id='{$row->dpid}' data-field='{$field}'>{$value}</span>";
            });
        }

        return $dt
            ->rawColumns($this->editableFields)
            ->make(true);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'field' => 'required|string',
            'value' => 'nullable|string',
        ]);

        $field = strtolower(trim($request->field));
        $value = trim(strip_tags($request->value));

        if (!in_array($field, $this->editableFields)) {
            return response()->json([
                'success' => false,
                'message' => 'Field tidak diizinkan',
            ], 403);
        }

        DB::table('CRUD_ORACLE.V_GANDA_NIK')
            ->where('dpid', $id)
            ->update([
                $field       => $value,
                'updated_at' => now(),
            ]);

        if ($field !== 'status') {
            DB::table('CRUD_ORACLE.V_GANDA_NIK')
                ->where('dpid', $id)
                ->whereIn(DB::raw('LOWER(status)'), ['aktif', 'baru'])
                ->update([
                    'status'     => 'ubah',
                    'keterangan' => 'U',
                ]);
        }

        return response()->json(['success' => true]);
    }
}