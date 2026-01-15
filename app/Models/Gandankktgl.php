<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gandankktgl extends Model
{
    protected $connection = 'oracle';
    protected $table = 'CRUD_ORACLE.V_GANDA_NKKTGL'; // tanpa spasi
    protected $primaryKey = 'dpid';
    public $timestamps = false;
    protected $guarded = [];
     protected $fillable = [
        'kec_id', 'kecamatan', 'kel_id', 'kelurahan',
        'dpid', 'nkk', 'nik', 'nama', 'tempat_lahir', 'tanggal_lahir',
        'sts_kawin', 'kelamin', 'alamat', 'rt', 'rw',
        'disabilitas', 'ektp', 'keterangan', 'sumber',
        'tps_id', 'tps', 'k1', 'k2', 'k3',
        'updated_at', 'status', 'rank', 'tahapan_id',
        'prov_asal', 'kab_asal', 'kec_asal', 'kel_id'
    ];
}

