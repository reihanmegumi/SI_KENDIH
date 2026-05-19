@extends('layout.app')

@section('content')
<div class="tw-bg-white tw-shadow-md tw-rounded-xl tw-p-6">

    <div class="tw-mb-6 tw-flex tw-items-center tw-justify-between">
        <h2 class="tw-text-2xl tw-font-semibold tw-text-slate-700">
            📋 Data UBH
        </h2>
        <a href="{{ route('export.pemilih') }}" 
   class="tw-bg-emerald-600 hover:tw-bg-emerald-700 tw-text-white tw-px-4 tw-py-2 tw-rounded-lg tw-text-sm tw-font-medium tw-flex tw-items-center tw-gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="tw-h-4 tw-w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
    </svg>
    Eksport Data UBH
</a>
    </div>

    <div class="tw-border tw-border-slate-200 tw-rounded-lg tw-overflow-hidden">
        <div class="tw-relative tw-overflow-x-auto tw-overflow-y-auto tw-max-h-[70vh]">
            <table id="dpaTable" class="tw-min-w-max tw-text-sm tw-text-left tw-text-slate-700">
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
                <tbody id="dpaBody" class="tw-divide-y tw-divide-slate-200">
                    <tr>
                        <td colspan="23" class="tw-text-center tw-py-8 tw-text-slate-400 tw-italic">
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
        ajax: {
            url: "{{ route('ubh.datatable') }}",
            type: 'GET',
            data: function (d) {
                d.search_value = d.search.value;
            }
        },
        pageLength: 100,
        scrollX: true,
        ordering: true,
        order: [[2, 'asc']],
        searching: true,

        dom: `
          <"tw-flex tw-justify-between tw-mb-3"f>
          rt
          <"tw-flex tw-justify-end tw-mt-3"p>
        `,

        language: {
            search: "",
            searchPlaceholder: " Cari Data...",
            paginate: { previous: "‹", next: "›" },
            processing: '<div class="tw-text-slate-500 tw-py-2">Memuat...</div>'
        },

        columns: [
            { data: 'kecamatan',     searchable: true },
            { data: 'kelurahan',     searchable: true },
            { data: 'dpid',          searchable: true,  orderable: false },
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
            { data: 'updated_at',    searchable: true,  orderable: false },
            { data: 'status',        searchable: true },
            { data: 'rank',          searchable: true },
            { data: 'tahapan_id',    searchable: true,  orderable: false },
        ],

        columnDefs: [
            {
                targets: [2, 19, 22],
                className: 'tw-bg-slate-50 tw-text-slate-400 tw-cursor-not-allowed',
            },
        ],
    });

    // ===============================
    // DIFF HIGHLIGHT via draw.dt
    // ===============================
    const diffMap = {
        0:  'diff_kecamatan',
        1:  'diff_kelurahan',
        3:  'diff_nkk',
        4:  'diff_nik',
        5:  'diff_nama',
        6:  'diff_tempat_lahir',
        7:  'diff_tanggal_lahir',
        8:  'diff_sts_kawin',
        9:  'diff_kelamin',
        10: 'diff_alamat',
        11: 'diff_rt',
        12: 'diff_rw',
        13: 'diff_disabilitas',
        14: 'diff_ektp',
        15: 'diff_keterangan',
        16: 'diff_sumber',
        17: 'diff_tps_id',
        18: 'diff_tps',
        20: 'diff_status',
        21: 'diff_rank',
    };

    $('#dpaTable').on('draw.dt', function () {
        table.rows().every(function () {
            const row     = this.node();
            const rowData = this.data();
            const cells   = $(row).find('td');

            Object.entries(diffMap).forEach(([colIdx, diffKey]) => {
                if (rowData[diffKey] == 1) {
                    cells.eq(parseInt(colIdx)).addClass('cell-diff');
                }
            });
        });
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

        let isSaving = false;

        function makeSpan(displayValue) {
            return $('<span>')
                .addClass('editable')
                .attr('data-id', id)
                .attr('data-field', field)
                .text(displayValue);
        }

        function restore() {
            if (input.is(':visible')) {
                input.replaceWith(makeSpan(oldValue));
            }
        }

        function save() {
            const newValue = input.val().trim();

            if (newValue === oldValue) {
                restore();
                return;
            }

            isSaving = true;
            input.prop('disabled', true).addClass('tw-opacity-50');

            $.ajax({
                url: `/ubh/${id}`,
                type: 'PATCH',
                data: {
                    field: field,
                    value: newValue,
                    _token: '{{ csrf_token() }}'
                },
                success: function (res) {
                    const newSpan = makeSpan(newValue);
                    input.replaceWith(newSpan);

                    const rowNode = newSpan.closest('tr')[0];
                    const dtRow   = table.row(rowNode);
                    if (dtRow.length) {
                        const rowData     = dtRow.data();
                        rowData[field]    = newValue;
                        const diffKey     = 'diff_' + field;
                        rowData[diffKey]  = res.diff ? 1 : 0;
                        dtRow.data(rowData);

                        const colIdx = parseInt(
                            Object.entries(diffMap).find(([, dk]) => dk === diffKey)?.[0]
                        );
                        if (!isNaN(colIdx)) {
                            const cell = $(rowNode).find('td').eq(colIdx);
                            if (res.diff) {
                                cell.addClass('cell-diff');
                            } else {
                                cell.removeClass('cell-diff');
                            }
                        }
                    }
                },
                error: function () {
                    alert('Gagal menyimpan');
                    isSaving = false;
                    input.prop('disabled', false).removeClass('tw-opacity-50');
                    restore();
                }
            });
        }

        input.on('keydown', function (e) {
            if (e.key === 'Escape') {
                isSaving = true;
                restore();
                return;
            }
            if (e.key === 'Enter') {
                e.preventDefault();
                save();
            }
        });

        input.on('blur', function () {
            if (!isSaving) {
                setTimeout(restore, 150);
            }
        });
    });

});
</script>
@endpush

@endsection