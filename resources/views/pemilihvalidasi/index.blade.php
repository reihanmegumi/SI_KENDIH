@extends('layout.app')

@section('content')
<div class="tw-bg-white tw-shadow-md tw-rounded-xl tw-p-6">

    <div class="tw-mb-6 tw-flex tw-items-center tw-justify-between">
        <h2 class="tw-text-2xl tw-font-semibold tw-text-slate-700">
            ⚠️ Data Pemilih Validasi
        </h2>
    </div>

    <div class="tw-border tw-border-slate-200 tw-rounded-lg tw-overflow-hidden">
        <div class="tw-relative tw-overflow-x-auto tw-overflow-y-auto tw-max-h-[70vh]">
            <table id="pemilihValidasiTable" class="tw-min-w-max tw-text-sm tw-text-left tw-text-slate-700">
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
                        <th class="tw-px-4 tw-py-3 tw-border">CREATED AT</th>
                    </tr>
                </thead>
                <tbody id="pemilihValidasiBody" class="tw-divide-y tw-divide-slate-200">
                    <tr>
                        <td colspan="33" class="tw-text-center tw-py-8 tw-text-slate-400 tw-italic">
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

    $('#pemilihValidasiTable').DataTable({
        processing: true,
        serverSide: true,

        ajax: {
            url: '/api/pemilih-validasi',
            type: 'GET',
            data: function (d) {
                d.search_value = d.search.value;
            }
        },

        pageLength: 100,
        lengthChange: false,
        scrollX: true,
        ordering: true,
        autoWidth: false,
        searching: true,

        dom: `
          <"tw-flex tw-flex-col md:tw-flex-row tw-gap-4 tw-justify-between tw-mb-4"
            <"tw-flex tw-items-center tw-gap-2"
              <"tw-relative"
                <"search-wrapper"f>
              >
            >
          >
          <"tw-overflow-x-auto"rt>
          <"tw-flex tw-justify-end tw-mt-4"p>
        `,

        language: {
            search: "",
            searchPlaceholder: " Cari Data...",
            paginate: { previous: "‹", next: "›" },
            processing: '<div class="tw-text-slate-500 tw-py-2">Memuat...</div>'
        },

        columns: [
            { data: 'kec_id',        searchable: true },
            { data: 'kecamatan',     searchable: true },
            { data: 'kel_id',        searchable: true },
            { data: 'kelurahan',     searchable: true },
            { data: 'dpid',          searchable: true },
            { data: 'nkk',           searchable: true },
            { data: 'nik',           searchable: true },
            { data: 'nama',          searchable: true },
            { data: 'tempat_lahir',  searchable: true },
            { data: 'tanggal_lahir', searchable: true },
            { data: 'sts_kawin',     searchable: true },
            { data: 'kelamin',       searchable: true },
            { data: 'alamat',        searchable: true },
            { data: 'rt',            searchable: true },
            { data: 'rw',            searchable: true },
            { data: 'disabilitas',   searchable: true },
            { data: 'ektp',          searchable: true },
            { data: 'keterangan',    searchable: true },
            { data: 'sumber',        searchable: true },
            { data: 'tps_id',        searchable: true },
            { data: 'tps',           searchable: true },
            { data: 'k1',            searchable: true },
            { data: 'k2',            searchable: true },
            { data: 'k3',            searchable: true },
            { data: 'updated_at',    searchable: true },
            { data: 'status',        searchable: true },
            { data: 'rank',          searchable: true },
            { data: 'tahapan_id',    searchable: true },
            { data: 'prov_asal',     searchable: true },
            { data: 'kab_asal',      searchable: true },
            { data: 'kec_asal',      searchable: true },
            { data: 'kel_asal',      searchable: true },
            { data: 'created_at',    searchable: false },
        ]
    });

});
</script>

@endsection