@extends('layout.app')

@section('title', 'Dashboard SIKENDIH')

@section('content')

@push('styles')
<style>
    .sidebar {
        position: fixed !important;
        top: 0;
        left: 0;
        height: 100vh !important;
        overflow-y: auto;
        z-index: 1000;
    }
    #content-wrapper {
        margin-left: 224px;
    }
</style>
@endpush

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard SIKENDIH</h1>
</div>

{{-- =============================== --}}
{{-- CARDS UTAMA --}}
{{-- =============================== --}}
<div class="row">

    @php
        $cards = [
            ['id'=>'alldpa',      'title'=>'ALLDPA',          'icon'=>'fa-database',     'color'=>'primary'],
            ['id'=>'alldpaa',     'title'=>'ALLDPA TMS',       'icon'=>'fa-database',     'color'=>'primary'],
            ['id'=>'dpa',         'title'=>'DPA',              'icon'=>'fa-users',         'color'=>'success'],
            ['id'=>'ubh',         'title'=>'UBH',              'icon'=>'fa-exchange-alt',  'color'=>'info'],
            ['id'=>'ganda_nik',   'title'=>'Ganda NIK',        'icon'=>'fa-id-card',       'color'=>'warning'],
            ['id'=>'ganda_nkknm', 'title'=>'Ganda NKK + Nama', 'icon'=>'fa-copy',          'color'=>'danger'],
            ['id'=>'ganda_nkktgl','title'=>'Ganda NKK + Tgl',  'icon'=>'fa-calendar-alt',  'color'=>'secondary'],
        ];
    @endphp

    @foreach ($cards as $card)
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-{{ $card['color'] }} shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-2xl font-weight-bold text-{{ $card['color'] }} text-uppercase mb-1">
                            {{ $card['title'] }}
                        </div>
                        <div class="text-4xl text-gray-600 mb-1">
                            <i class="fas fa-mars fa-2x tw-text-blue-500"></i> <span id="l-{{ $card['id'] }}">-</span>
                            &nbsp; | &nbsp;
                            <i class="fas fa-venus fa-2x tw-text-pink-500"></i> <span id="p-{{ $card['id'] }}">-</span>
                        </div>
                        <hr class="tw-my-2 tw-border-slate-300">
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span id="total-{{ $card['id'] }}">...</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas {{ $card['icon'] }} fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

</div>

{{-- =============================== --}}
{{-- REKAP PERUBAHAN UBH --}}
{{-- =============================== --}}
<div class="d-sm-flex align-items-center justify-content-between mb-3 mt-2">
    <h5 class="h5 mb-0 text-gray-700 font-weight-bold">
        <i class="fas fa-exchange-alt text-info mr-2"></i> Rekap Perubahan Data UBH vs DPA
    </h5>
</div>

<div class="row">

    @php
        $rekapFields = [
            'nkk'           => ['label'=>'NKK',          'icon'=>'fa-home',           'color'=>'info'],
            'nik'           => ['label'=>'NIK',          'icon'=>'fa-id-card',        'color'=>'info'],
            'nama'          => ['label'=>'Nama',         'icon'=>'fa-user',           'color'=>'success'],
            'tempat_lahir'  => ['label'=>'Tempat Lahir', 'icon'=>'fa-city',           'color'=>'success'],
            'tanggal_lahir' => ['label'=>'Tanggal Lahir','icon'=>'fa-birthday-cake',  'color'=>'success'],
            'sts_kawin'     => ['label'=>'Status Kawin', 'icon'=>'fa-heart',          'color'=>'warning'],
            'kelamin'       => ['label'=>'Kelamin',      'icon'=>'fa-venus-mars',     'color'=>'warning'],
            'alamat'        => ['label'=>'Alamat',       'icon'=>'fa-road',           'color'=>'warning'],
            'rt'            => ['label'=>'RT',           'icon'=>'fa-map',            'color'=>'secondary'],
            'rw'            => ['label'=>'RW',           'icon'=>'fa-map',            'color'=>'secondary'],
            'disabilitas'   => ['label'=>'Disabilitas',  'icon'=>'fa-wheelchair',     'color'=>'secondary'],
            'ektp'          => ['label'=>'eKTP',         'icon'=>'fa-id-badge',       'color'=>'secondary'],
            'keterangan'    => ['label'=>'Keterangan',   'icon'=>'fa-sticky-note',    'color'=>'secondary'],
            'sumber'        => ['label'=>'Sumber',       'icon'=>'fa-database',       'color'=>'secondary'],
            'tps_id'        => ['label'=>'TPS ID',       'icon'=>'fa-vote-yea',       'color'=>'danger'],
            'tps'           => ['label'=>'TPS',          'icon'=>'fa-vote-yea',       'color'=>'danger'],
            'status'        => ['label'=>'Status',       'icon'=>'fa-flag',           'color'=>'danger'],
            'rank'          => ['label'=>'Rank',         'icon'=>'fa-sort-numeric-up','color'=>'danger'],
        ];
    @endphp

    @foreach ($rekapFields as $key => $field)
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-{{ $field['color'] }} shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-2xl font-weight-bold text-{{ $field['color'] }} text-uppercase mb-1">
                            Ubah {{ $field['label'] }}
                        </div>
                        <div class="text-4xl text-gray-600 mb-1">
                            <i class="fas fa-mars fa-2x tw-text-blue-500"></i> <span id="ubh-l-{{ $key }}">-</span>
                            &nbsp; | &nbsp;
                            <i class="fas fa-venus fa-2x tw-text-pink-500"></i> <span id="ubh-p-{{ $key }}">-</span>
                        </div>
                        <hr class="tw-my-2 tw-border-slate-300">
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span id="ubh-total-{{ $key }}">...</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas {{ $field['icon'] }} fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    {{-- CARD TOTAL BARIS BERUBAH --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-dark shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-2xl font-weight-bold text-dark text-uppercase mb-1">
                            Total Baris Berubah
                        </div>
                        <div class="text-4xl text-gray-600 mb-1">
                            <i class="fas fa-mars fa-2x tw-text-blue-500"></i> <span id="ubh-l-_total">-</span>
                            &nbsp; | &nbsp;
                            <i class="fas fa-venus fa-2x tw-text-pink-500"></i> <span id="ubh-p-_total">-</span>
                        </div>
                        <hr class="tw-my-2 tw-border-slate-300">
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <span id="ubh-total-_total">...</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('/api/dashboard-summary')
        .then(res => res.json())
        .then(data => {

            // ── CARDS UTAMA ──────────────────────────────
            Object.keys(data).forEach(key => {
                const lEl = document.getElementById('l-' + key);
                if (lEl) {
                    lEl.innerText = data[key].laki_laki.toLocaleString();
                    document.getElementById('p-'     + key).innerText = data[key].perempuan.toLocaleString();
                    document.getElementById('total-' + key).innerText = data[key].total.toLocaleString();
                }
            });

            // ── REKAP UBH ────────────────────────────────
            if (data.ubh_rekap) {
                Object.keys(data.ubh_rekap).forEach(field => {
                    const lEl   = document.getElementById('ubh-l-'     + field);
                    const pEl   = document.getElementById('ubh-p-'     + field);
                    const totEl = document.getElementById('ubh-total-' + field);

                    if (lEl)   lEl.innerText   = data.ubh_rekap[field].laki_laki.toLocaleString();
                    if (pEl)   pEl.innerText   = data.ubh_rekap[field].perempuan.toLocaleString();
                    if (totEl) totEl.innerText = data.ubh_rekap[field].total.toLocaleString();
                });
            }

        })
        .catch(err => console.error(err));
});
</script>
@endpush