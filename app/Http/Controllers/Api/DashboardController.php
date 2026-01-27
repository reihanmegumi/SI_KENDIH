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

class DashboardController extends Controller
{
    public function index()
    {
        return response()->json([
            'alldpa'      => $this->countGender(new Alldpa),
            'dpa'         => $this->countGender(new Dpa),
            'ubh'         => $this->countGender(new Ubh),
            'ganda_nik'   => $this->countGender(new GandaNik),
            'ganda_nkknm' => $this->countGender(new GandaNkknm),
            'ganda_nkktgl'=> $this->countGender(new GandaNkktgl),
            'alldpaa'      => $this->countGender(new Alldpaa),
        ]);
    }

    private function countGender($model)
    {
        $laki = (clone $model)->where('kelamin', 'L')->count();
        $perempuan = (clone $model)->where('kelamin', 'P')->count();

        return [
            'laki_laki'  => $laki,
            'perempuan' => $perempuan,
            'total'     => $laki + $perempuan,
        ];
    }
}
