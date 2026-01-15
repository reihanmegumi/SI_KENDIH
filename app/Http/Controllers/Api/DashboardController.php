<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alldpa;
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
            'alldpa'      => Alldpa::count(),
            'dpa'         => Dpa::count(),
            'ubh'         => Ubh::count(),
            'ganda_nik'   => GandaNik::count(),
            'ganda_nkknm' => GandaNkknm::count(),
            'ganda_nkktgl'=> GandaNkktgl::count(),
        ]);
    }
}
