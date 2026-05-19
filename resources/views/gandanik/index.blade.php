@extends('layout.app')

@section('content')
<div class="tw-bg-white tw-shadow-md tw-rounded-xl tw-p-6">

    {{-- Judul --}}
    <div class="tw-mb-6 tw-flex tw-items-center tw-justify-between">
        <h2 class="tw-text-2xl tw-font-semibold tw-text-slate-700">
            📋 Data Ganda NIK
        </h2>
    </div>

    {{-- Wrapper Table --}}
    <div class="tw-border tw-border-slate-200 tw-rounded-lg tw-overflow-hidden">
        <div class="tw-relative tw-overflow-x-auto tw-overflow-y-auto tw-max-h-[70vh]">

            <table id="dpaTable" class="tw-min-w-max tw-text-sm tw-text-left tw-text-slate-700">
                <thead class="tw-bg-slate-100 tw-uppercase tw-text-xs tw-text-slate-600 tw-sticky tw-top-0 tw-z-10">
                    <tr>
                        <th class="tw-px-4 tw-py-3 tw-border">KEC ID</th>        {{-- 0  read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KECAMATAN</th>     {{-- 1 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KEL ID</th>        {{-- 2  read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KELURAHAN</th>     {{-- 3 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">DPID</th>          {{-- 4  read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">NKK</th>           {{-- 5 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">NIK</th>           {{-- 6 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">NAMA</th>          {{-- 7 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">TEMPAT LAHIR</th>  {{-- 8 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">TANGGAL LAHIR</th> {{-- 9 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">STATUS KAWIN</th>  {{-- 10 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KELAMIN</th>       {{-- 11 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">ALAMAT</th>        {{-- 12 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">RT</th>            {{-- 13 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">RW</th>            {{-- 14 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">DISABILITAS</th>   {{-- 15 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">EKTP</th>          {{-- 16 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KETERANGAN</th>    {{-- 17 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">SUMBER</th>        {{-- 18 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">TPS ID</th>        {{-- 19 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">TPS</th>           {{-- 20 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">K1</th>            {{-- 21 read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">K2</th>            {{-- 22 read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">K3</th>            {{-- 23 read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">UPDATED AT</th>    {{-- 24 read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">STATUS</th>        {{-- 25 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">RANK</th>          {{-- 26 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">TAHAPAN ID</th>    {{-- 27 read-only --}}
                        <th class="tw-px-4 tw-py-3 tw-border">PROV ASAL</th>     {{-- 28 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KAB ASAL</th>      {{-- 29 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KEC ASAL</th>      {{-- 30 --}}
                        <th class="tw-px-4 tw-py-3 tw-border">KEL ASAL</th>      {{-- 31 --}}
                    </tr>
                </thead>
                <tbody class="tw-divide-y tw-divide-slate-200">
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

@push('scripts')
<script>
$(function () {

    const table = $('#dpaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: '/api/gandanik', type: 'GET' },
        pageLength: 100,
        lengthChange: false,
        scrollX: true,
        ordering: true,
        order: [[4, 'asc']], // sort by DPID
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
            { data: 'kec_id',       orderable: false, searchable: false }, // 0
            { data: 'kecamatan' },   // 1
            { data: 'kel_id',       orderable: false, searchable: false }, // 2
            { data: 'kelurahan' },   // 3
            { data: 'dpid',         orderable: false, searchable: false }, // 4
            { data: 'nkk' },         // 5
            { data: 'nik' },         // 6
            { data: 'nama' },        // 7
            { data: 'tempat_lahir' },// 8
            { data: 'tanggal_lahir'},// 9
            { data: 'sts_kawin' },   // 10
            { data: 'kelamin' },     // 11
            { data: 'alamat' },      // 12
            { data: 'rt' },          // 13
            { data: 'rw' },          // 14
            { data: 'disabilitas' }, // 15
            { data: 'ektp' },        // 16
            { data: 'keterangan' },  // 17
            { data: 'sumber' },      // 18
            { data: 'tps_id' },      // 19
            { data: 'tps' },         // 20
            { data: 'k1',           orderable: false, searchable: false }, // 21
            { data: 'k2',           orderable: false, searchable: false }, // 22
            { data: 'k3',           orderable: false, searchable: false }, // 23
            { data: 'updated_at',   orderable: false, searchable: false }, // 24
            { data: 'status' },      // 25
            { data: 'rank' },        // 26
            { data: 'tahapan_id',   orderable: false, searchable: false }, // 27
            { data: 'prov_asal' },   // 28
            { data: 'kab_asal' },    // 29
            { data: 'kec_asal' },    // 30
            { data: 'kel_asal' },    // 31
        ],

        columnDefs: [
            {
                targets: [0, 2, 4, 21, 22, 23, 24, 27],
                className: 'tw-bg-slate-50 tw-text-slate-400 tw-cursor-not-allowed',
            },
        ],
    });

    // ===============================
    // INLINE EDIT
    // ===============================
    $('#dpaTable').on('dblclick', '.editable', function () {

        if ($(this).find('input').length) return;

        const span     = $(this);
        const oldValue = span.text().trim();
        const field    = span.data('field');
        const id       = span.data('id');

        const input = $('<input>')
            .val(oldValue)
            .addClass('tw-border tw-border-blue-400 tw-px-1 tw-w-full tw-text-sm tw-rounded')
            .data('old', oldValue);

        span.replaceWith(input);
        input.focus().select();

        function makeSpan() {
            return $('<span>')
                .addClass('editable')
                .attr('data-id', id)
                .attr('data-field', field)
                .text(oldValue);
        }

        function restore() {
            if (input.is(':visible')) input.replaceWith(makeSpan());
        }

        function save() {
            const newValue = input.val().trim();
            if (newValue === oldValue) { restore(); return; }

            $.ajax({
                url: `/gandanik/${id}`,
                type: 'PATCH',
                data: { field, value: newValue, _token: '{{ csrf_token() }}' },
                success: () => table.ajax.reload(null, false),
                error:   () => { alert('Gagal menyimpan'); restore(); }
            });
        }

        input.on('keydown', function (e) {
            if (e.key === 'Escape') { restore(); return; }
            if (e.key === 'Enter')  { e.preventDefault(); save(); }
        });

        input.on('blur', function () {
            setTimeout(restore, 150);
        });
    });

});
</script>
@endpush

@endsection