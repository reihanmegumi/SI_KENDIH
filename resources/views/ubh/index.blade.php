@extends('layout.app')

@section('content')
<div class="tw-bg-white tw-shadow-md tw-rounded-xl tw-p-6">

    {{-- Judul --}}
    <div class="tw-mb-6 tw-flex tw-items-center tw-justify-between">
        <h2 class="tw-text-2xl tw-font-semibold tw-text-slate-700">
            📋 Data UBH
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
                        <th class="tw-px-4 tw-py-3 tw-border">KECAMATAN</th>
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
                        <th class="tw-px-4 tw-py-3 tw-border">UPDATED AT</th>
                        <th class="tw-px-4 tw-py-3 tw-border">STATUS</th>
                        <th class="tw-px-4 tw-py-3 tw-border">RANK</th>
                        <th class="tw-px-4 tw-py-3 tw-border">TAHAPAN ID</th>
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
@push('scripts')
<script>
$(function () {

    const table = $('#dpaTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('ubh.datatable') }}",
        pageLength: 100,
        scrollX: true,
        ordering: true,

        dom: `
          <"tw-flex tw-justify-between tw-mb-3"f>
          rt
          <"tw-flex tw-justify-end tw-mt-3"p>
        `,

        columns: [
            { data: 'kecamatan' },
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
            { data: 'updated_at' },
            { data: 'status' },
            { data: 'rank' },
            { data: 'tahapan_id' },
        ],

        // ✅ BG BIRU DI TD (CELL)
       columnDefs: [
    {
        targets: 3, // NKK
        createdCell: function (td, cellData, rowData) {
            if (rowData.diff_nkk == 1) {
                td.classList.add('cell-diff');
            }
        }
    },
    {
        targets: 4, // NIK
        createdCell: function (td, cellData, rowData) {
            if (rowData.diff_nik == 1) {
                td.classList.add('cell-diff');
            }
        }
    },
    {
        targets: 5, // NAMA
        createdCell: function (td, cellData, rowData) {
            if (rowData.diff_nama == 1) {
                td.classList.add('cell-diff');
            }
        }
    },
    {
        targets: 10, // ALAMAT
        createdCell: function (td, cellData, rowData) {
            if (rowData.diff_alamat == 1) {
                td.classList.add('cell-diff');
            }
        }
    }
   
]

    });

    // ===============================
    // INLINE EDIT
    // ===============================
    $('#dpaTable').on('dblclick', '.editable', function () {

        if ($(this).find('input').length) return;

        const span = $(this);
        const oldValue = span.text().trim();
        const field = span.data('field');
        const id = span.data('id');

        const input = $('<input>')
            .val(oldValue)
            .addClass('tw-border tw-px-1 tw-w-full tw-text-sm')
            .data('old', oldValue);

        span.replaceWith(input);
        input.focus().select();

        input.on('keydown', function (e) {

            if (e.key === 'Escape') {
                input.replaceWith(span.text(oldValue));
                return;
            }

            if (e.key === 'Enter') {
                const newValue = input.val().trim();

                if (newValue === oldValue) {
                    input.replaceWith(span.text(oldValue));
                    return;
                }

                $.ajax({
                    url: `/ubh/${id}`,
                    type: 'PATCH',
                    data: {
                        field: field,
                        value: newValue,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function () {
                        table.ajax.reload(null, false);
                    },
                    error: function () {
                        alert('Gagal menyimpan');
                        input.replaceWith(span.text(oldValue));
                    }
                });
            }
        });

        input.on('blur', function () {
            input.replaceWith(span.text(oldValue));
        });
    });

});
</script>
@endpush

@endsection
