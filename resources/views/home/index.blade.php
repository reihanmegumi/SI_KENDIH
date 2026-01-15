@extends('layout.app')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-lg-10">

        <div class="card shadow mb-4">
            <div class="card-body text-center py-5">

                <h1 class="h3 mb-3 font-weight-bold text-gray-800">
                    👋 Selamat Datang di Aplikasi <span class="text-primary">SI KENDIH</span>
                </h1>

                <p class="text-gray-600 mb-4">
                    Sistem Informasi Kendali dan Validasi Data Pemilih
                </p>

                <div class="row mt-5">
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-4 h-100">
                            <i class="fas fa-database fa-2x text-primary mb-3"></i>
                            <h6 class="font-weight-bold">Data DPA</h6>
                            <p class="small text-gray-500">
                                Pengelolaan dan validasi data pemilih aktif.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-4 h-100">
                            <i class="fas fa-exchange-alt fa-2x text-warning mb-3"></i>
                            <h6 class="font-weight-bold">UBH</h6>
                            <p class="small text-gray-500">
                                Perbandingan dan perubahan data UBH terhadap DPA.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-4 h-100">
                            <i class="fas fa-copy fa-2x text-danger mb-3"></i>
                            <h6 class="font-weight-bold">Data Ganda</h6>
                            <p class="small text-gray-500">
                                Deteksi NIK, NKK, dan data ganda secara otomatis.
                            </p>
                        </div>
                    </div>
                </div>


            </div>
        </div>

    </div>
</div>
@endsection
