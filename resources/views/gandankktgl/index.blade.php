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
        <div class="tw-relative tw-overflow-x-auto tw-overflow-y-auto tw-max-h-[70vh]">

            <table id="dpaTable" class="tw-min-w-max tw-text-sm tw-text-left tw-text-slate-700">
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
        ajax: { url: '/api/gandankktgl', type: 'GET' },
        pageLength: 100,
        lengthChange: false,
        scrollX: true,
        ordering: true,
        order: [[4, 'asc']],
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
            { data: 'kec_id',       orderable: false, searchable: false },
            { data: 'kecamatan' },
            { data: 'kel_id',       orderable: false, searchable: false },
            { data: 'kelurahan' },
            { data: 'dpid',         orderable: false, searchable: false },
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
            { data: 'k1',           orderable: false, searchable: false },
            { data: 'k2',           orderable: false, searchable: false },
            { data: 'k3',           orderable: false, searchable: false },
            { data: 'updated_at',   orderable: false, searchable: false },
            { data: 'status' },
            { data: 'rank' },
            { data: 'tahapan_id',   orderable: false, searchable: false },
            { data: 'prov_asal' },
            { data: 'kab_asal' },
            { data: 'kec_asal' },
            { data: 'kel_asal' },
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
                url: `/gandankktgl/${id}`,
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