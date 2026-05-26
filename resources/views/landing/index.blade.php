@extends('layouts.app')

@section('content')

<div class="hero text-center mb-5">
    <h1>Selamat Datang di Gado-Gado Bu Nurseha 🥗</h1>
    <p class="mt-3">Nikmati gado-gado khas dengan bumbu kacang autentik!</p>

    <a href="{{ route('login') }}" class="btn btn-primary-custom mt-3 px-4 py-2">
        Pesan Sekarang
    </a>
</div>

<div class="row text-center">

    <div class="col-md-4 mb-4">
        <div class="card feature-card p-4">
            <div class="icon mb-2">🥬</div>
            <h5 class="fw-bold">Fresh</h5>
            <p>Bahan segar setiap hari</p>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card feature-card p-4">
            <div class="icon mb-2">🥜</div>
            <h5 class="fw-bold">Autentik</h5>
            <p>Bumbu kacang khas rumahan</p>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card feature-card p-4">
            <div class="icon mb-2">🚀</div>
            <h5 class="fw-bold">Cepat</h5>
            <p>Pemesanan mudah & cepat</p>
        </div>
    </div>

</div>

@endsection