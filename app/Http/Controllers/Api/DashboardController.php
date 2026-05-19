<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alldpa;
use App\Models\Alldpaa;
use App\Models\Dpa;
use App\Models\Ubh;
use App\Models\GandaNik;
use App\Models\GandaNkknm;
use App\Models\GandaNkktgl;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'alldpa'       => $this->countGender(new Alldpa),
            'dpa'          => $this->countGender(new Dpa),
            'ubh'          => $this->countGender(new Ubh),
            'ganda_nik'    => $this->countGender(new GandaNik),
            'ganda_nkknm'  => $this->countGender(new GandaNkknm),
            'ganda_nkktgl' => $this->countGender(new GandaNkktgl),
            'alldpaa'      => $this->countGender(new Alldpaa),
            'ubh_rekap'    => $this->ubhRekap(),
        ]);
    }

    private function countGender($model)
    {
        $laki      = (clone $model)->where('kelamin', 'L')->count();
        $perempuan = (clone $model)->where('kelamin', 'P')->count();

        return [
            'laki_laki' => $laki,
            'perempuan' => $perempuan,
            'total'     => $laki + $perempuan,
        ];
    }

    private function ubhRekap()
    {
        // Semua field yang punya diff flag (sesuai UbhController)
        $diffFields = [
            'nkk'          => 'NKK',
            'nik'          => 'NIK',
            'nama'         => 'NAMA',
            'tempat_lahir' => 'TEMPAT_LAHIR',
            'tanggal_lahir'=> 'TANGGAL_LAHIR',
            'sts_kawin'    => 'STS_KAWIN',
            'kelamin'      => 'KELAMIN',
            'alamat'       => 'ALAMAT',
            'rt'           => 'RT',
            'rw'           => 'RW',
            'disabilitas'  => 'DISABILITAS',
            'ektp'         => 'EKTP',
            'keterangan'   => 'KETERANGAN',
            'sumber'       => 'SUMBER',
            'tps_id'       => 'TPS_ID',
            'tps'          => 'TPS',
            'status'       => 'STATUS',
            'rank'         => 'RANK',
        ];

        $result = [];

        foreach ($diffFields as $key => $col) {
            $base = DB::connection('oracle')
                ->table('CRUD_ORACLE.UBH as u')
                ->leftJoin('CRUD_ORACLE.DPA as d', 'u.dpid', '=', 'd.dpid')
                ->whereRaw("TRIM(u.{$col}) != TRIM(d.{$col})");

            $laki      = (clone $base)->where('u.kelamin', 'L')->count();
            $perempuan = (clone $base)->where('u.kelamin', 'P')->count();

            $result[$key] = [
                'laki_laki' => $laki,
                'perempuan' => $perempuan,
                'total'     => $laki + $perempuan,
            ];
        }

        // Total baris unik yang punya minimal 1 field berbeda
        $whereAny = collect($diffFields)->map(fn($col) =>
            "TRIM(u.{$col}) != TRIM(d.{$col})"
        )->implode(' OR ');

        $totalBase = DB::connection('oracle')
            ->table('CRUD_ORACLE.UBH as u')
            ->leftJoin('CRUD_ORACLE.DPA as d', 'u.dpid', '=', 'd.dpid')
            ->whereRaw("({$whereAny})");

        $totalL = (clone $totalBase)->where('u.kelamin', 'L')->count();
        $totalP = (clone $totalBase)->where('u.kelamin', 'P')->count();

        $result['_total'] = [
            'laki_laki' => $totalL,
            'perempuan' => $totalP,
            'total'     => $totalL + $totalP,
        ];

        return $result;
    }
}