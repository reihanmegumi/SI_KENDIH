@extends('layout.app')

@section('content')
<div class="tw-bg-white tw-shadow-md tw-rounded-xl tw-p-6">

    {{-- Judul --}}
    <div class="tw-mb-6 tw-flex tw-items-center tw-justify-between">
        <h2 class="tw-text-2xl tw-font-semibold tw-text-slate-700">
            📋 Data Ganda NKK+TANGGAL LAHIR
        </h2>
    </div>

    {{-- Wrapper Table --}}
    <div class="tw-border tw-border-slate-200 tw-rounded-lg tw-overflow-hidden">

        {{-- SCROLL WRAPPER --}}
        <div class="tw-relative tw-overflow-x-auto tw-overflow-y-auto tw-max-h-[70vh]">

            <table id="dpaTable" class="tw-min-w-max tw-text-sm tw-text-left tw-text-slate-700">

                {{-- HEADER --}}
                <thead class="tw-bg-slate-100 tw-uppercase tw-text-xs tw-text-slate-600 tw-sticky tw-top-0 tw-z-10">
                    <tr>
                        <th class="tw-px-4 tw-py-3 tw-border">KEC ID</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KECAMATAN</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KEL ID</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KELURAHAN</th>
                        <th class="tw-px-4 tw-py-3 tw-border">DPID</th>
                        <th class="tw-px-4 tw-py-3 tw-border">NKK</th>
                        <th class="tw-px-4 tw-py-3 tw-border">NIK</th>
                        <th class="tw-px-4 tw-py-3 tw-border">NAMA</th>
                        <th class="tw-px-4 tw-py-3 tw-border">TEMPAT LAHIR</th>
                        <th class="tw-px-4 tw-py-3 tw-border">TANGGAL LAHIR</th>
                        <th class="tw-px-4 tw-py-3 tw-border">STATUS KAWIN</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KELAMIN</th>
                        <th class="tw-px-4 tw-py-3 tw-border">ALAMAT</th>
                        <th class="tw-px-4 tw-py-3 tw-border">RT</th>
                        <th class="tw-px-4 tw-py-3 tw-border">RW</th>
                        <th class="tw-px-4 tw-py-3 tw-border">DISABILITAS</th>
                        <th class="tw-px-4 tw-py-3 tw-border">EKTP</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KETERANGAN</th>
                        <th class="tw-px-4 tw-py-3 tw-border">SUMBER</th>
                        <th class="tw-px-4 tw-py-3 tw-border">TPS ID</th>
                        <th class="tw-px-4 tw-py-3 tw-border">TPS</th>
                        <th class="tw-px-4 tw-py-3 tw-border">K1</th>
                        <th class="tw-px-4 tw-py-3 tw-border">K2</th>
                        <th class="tw-px-4 tw-py-3 tw-border">K3</th>
                        <th class="tw-px-4 tw-py-3 tw-border">UPDATED AT</th>
                        <th class="tw-px-4 tw-py-3 tw-border">STATUS</th>
                        <th class="tw-px-4 tw-py-3 tw-border">RANK</th>
                        <th class="tw-px-4 tw-py-3 tw-border">TAHAPAN ID</th>
                        <th class="tw-px-4 tw-py-3 tw-border">PROV ASAL</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KAB ASAL</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KEC ASAL</th>
                        <th class="tw-px-4 tw-py-3 tw-border">KEL ASAL</th>
                    </tr>
                </thead>

                {{-- BODY --}}
                <tbody id="dpaBody" class="tw-divide-y tw-divide-slate-200">
                    <tr>
                        <td colspan="32" class="tw-text-center tw-py-8 tw-text-slate-400 tw-italic">
                            Memuat data...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    $('#dpaTable').DataTable({
        processing: true,
        serverSide: true, // ✅ INI SERVER SIDE NYA

        ajax: {
            url: '/api/gandankktgl',
            type: 'GET'
        },

        pageLength: 100,
        lengthChange: false,
        scrollX: true,
        ordering: true,
        autoWidth: false,

        dom: `
          <"tw-flex tw-flex-col md:tw-flex-row tw-gap-4 tw-justify-between tw-mb-4"
            <"tw-flex tw-items-center"f>
          >
          <"tw-overflow-x-auto"rt>
          <"tw-flex tw-justify-end tw-mt-4"p>
        `,

        language: {
            search: "",
            searchPlaceholder: "Cari data...",
            paginate: { previous: "‹", next: "›" }
        },

        columns: [
            { data: 'kec_id' },
            { data: 'kecamatan' },
            { data: 'kel_id' },
            { data: 'kelurahan' },
            { data: 'dpid' },
            { data: 'nkk' },
            { data: 'nik' },
            { data: 'nama' },
            { data: 'tempat_lahir' },
            { data: 'tanggal_lahir' },
            { data: 'sts_kawin' },
            { data: 'kelamin' },
            { data: 'alamat' },
            { data: 'rt' },
            { data: 'rw' },
            { data: 'disabilitas' },
            { data: 'ektp' },
            { data: 'keterangan' },
            { data: 'sumber' },
            { data: 'tps_id' },
            { data: 'tps' },
            { data: 'k1' },
            { data: 'k2' },
            { data: 'k3' },
            { data: 'updated_at' },
            { data: 'status' },
            { data: 'rank' },
            { data: 'tahapan_id' },
            { data: 'prov_asal' },
            { data: 'kab_asal' },
            { data: 'kec_asal' },
            { data: 'kel_asal' }
        ]
    });

});
</script>

@endsection
