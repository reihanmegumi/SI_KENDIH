@extends('layout.app')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard SIKENDIH</h1>
</div>

<div class="row">

    @php
        $cards = [
            ['id'=>'alldpa','title'=>'ALLDPA','icon'=>'fa-database','color'=>'primary'],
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
                        <div class="text-xs font-weight-bold text-{{ $card['color'] }} text-uppercase mb-1">
                            {{ $card['title'] }}
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"
                             id="count-{{ $card['id'] }}">
                            ...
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
            document.getElementById('count-alldpa').innerText = data.alldpa;
            document.getElementById('count-dpa').innerText = data.dpa;
            document.getElementById('count-ubh').innerText = data.ubh;
            document.getElementById('count-ganda_nik').innerText = data.ganda_nik;
            document.getElementById('count-ganda_nkknm').innerText = data.ganda_nkknm;
            document.getElementById('count-ganda_nkktgl').innerText = data.ganda_nkktgl;
        })
        .catch(err => {
            console.error(err);
        });
});
</script>
@endpush
