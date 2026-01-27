@extends('layout.app')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard SIKENDIH</h1>
</div>

<div class="row">

    @php
        $cards = [
            ['id'=>'alldpa','title'=>'ALLDPA','icon'=>'fa-database','color'=>'primary'],
            ['id'=>'alldpaa','title'=>'ALLDPA TMS','icon'=>'fa-database','color'=>'primary'],
            ['id'=>'dpa','title'=>'DPA','icon'=>'fa-users','color'=>'success'],
            ['id'=>'ubh','title'=>'UBH','icon'=>'fa-exchange-alt','color'=>'info'],
            ['id'=>'ganda_nik','title'=>'Ganda NIK','icon'=>'fa-id-card','color'=>'warning'],
            ['id'=>'ganda_nkknm','title'=>'Ganda NKK + Nama','icon'=>'fa-copy','color'=>'danger'],
            ['id'=>'ganda_nkktgl','title'=>'Ganda NKK + Tgl','icon'=>'fa-calendar-alt','color'=>'secondary'],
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

                    <!-- L + P -->
                    <div class="text-4xl text-gray-600 mb-1"><i class="fas fa-mars fa-2x tw-text-blue-500"></i> <span id="l-{{ $card['id'] }}">-</span>
                        &nbsp; | &nbsp;
                        <i class="fas fa-venus fa-2x tw-text-pink-500"></i> <span id="p-{{ $card['id'] }}">-</span>
                    </div>
                    
                    <hr class="tw-my-2 tw-border-slate-300">
                    <!-- TOTAL -->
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

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('/api/dashboard-summary')
        .then(res => res.json())
        .then(data => {

            Object.keys(data).forEach(key => {
                document.getElementById('l-' + key).innerText =
                    data[key].laki_laki.toLocaleString();

                document.getElementById('p-' + key).innerText =
                    data[key].perempuan.toLocaleString();

                document.getElementById('total-' + key).innerText =
                    data[key].total.toLocaleString();
            });

        })
        .catch(err => console.error(err));
});
</script>
@endpush

