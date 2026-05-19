<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Carbon\Carbon;

class PemilihExport implements FromQuery, WithMapping, WithHeadings, WithCustomCsvSettings, WithChunkReading
{
    public function query()
    {
        return DB::table('CRUD_ORACLE.UBH')
                 ->whereRaw("TRIM(KETERANGAN) <> '0'")
                 ->orderBy('DPID', 'asc');
    }

    public function chunkSize(): int
    {
        return 1000;
    }

   public function map($row): array
    {
        $data = array_change_key_case((array) $row, CASE_LOWER);

        // Fungsi helper lokal untuk memastikan jika kosong jadi "null"
        $clean = function($value) {
            // Jika nilai null, string kosong, atau hanya spasi, ubah jadi "null"
            return (is_null($value) || trim($value) === '') ? 'null' : $value;
        };

        return [
            $clean($data['kec_id'] ?? ''),
            $clean($data['kecamatan'] ?? ''),
            $clean($data['kel_id'] ?? ''),
            $clean($data['kelurahan'] ?? ''),
            $clean($data['dpid'] ?? ''),
            $clean($data['nkk'] ?? ''),
            $clean($data['nik'] ?? ''),
            $clean($data['nama'] ?? ''),
            $clean($data['tempat_lahir'] ?? ''),
            isset($data['tanggal_lahir']) ? Carbon::parse($data['tanggal_lahir'])->format('d|m|Y') : 'null',
            $clean($data['sts_kawin'] ?? ''),
            $clean($data['kelamin'] ?? ''),
            $clean($data['alamat'] ?? ''),
            $clean($data['rt'] ?? ''),
            $clean($data['rw'] ?? ''),
            $clean($data['disabilitas'] ?? ''),
            $clean($data['ektp'] ?? ''),
            $clean($data['keterangan'] ?? ''),
            $clean($data['sumber'] ?? ''),
            $clean($data['tps_id'] ?? ''),
            $clean($data['tps'] ?? ''),
            $clean($data['k1'] ?? ''),
            $clean($data['k2'] ?? ''),
            $clean($data['k3'] ?? ''),
            isset($data['updated_at']) ? Carbon::parse($data['updated_at'])->format('Y-m-d') : 'null',
            $clean($data['status'] ?? ''),
            $clean($data['rank'] ?? ''),
            $clean($data['tahapan_id'] ?? ''),
            $clean($data['prov_asal'] ?? ''),
            $clean($data['kab_asal'] ?? ''),
            $clean($data['kec_asal'] ?? ''),
            $clean($data['kel_asal'] ?? ''),
        ];
    }

    public function headings(): array
    {
        return [
            'KEC_ID', 'KECAMATAN', 'KEL_ID', 'KELURAHAN', 'DPID', 'NKK', 'NIK', 'NAMA',
            'TEMPAT_LAHIR', 'TANGGAL_LAHIR', 'STS_KAWIN', 'KELAMIN', 'ALAMAT',
            'RT', 'RW', 'DISABILITAS', 'EKTP', 'KETERANGAN', 'SUMBER',
            'TPS_ID', 'TPS', 'K1', 'K2', 'K3', 'UPDATED_AT', 'STATUS', 'RANK', 
            'TAHAPAN_ID', 'PROV_ASAL', 'KAB_ASAL', 'KEC_ASAL', 'KEL_ASAL'
        ];
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter' => '#',
            'enclosure' => '', // Ini kunci untuk menghilangkan tanda kutip
        ];
    }
}