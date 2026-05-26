@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-10">

        <!-- Header / Hero -->
        <div class="text-center mb-5 p-5 rounded" 
             style="background: linear-gradient(135deg, rgba(45,106,79,0.1), rgba(29,53,87,0.1));">

            <h2 class="fw-bold" style="color:#1b4332;">
                Tentang Kami 🥗
            </h2>
            <p class="text-muted mt-2">
                Mengenal lebih dekat Gado-Gado Bu Nurseha
            </p>
        </div>

        <!-- Content Card -->
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius:15px;">
            <p>
                <strong>Gado-Gado Bu Nurseha</strong> adalah usaha kuliner rumahan 
                yang menyediakan gado-gado dengan cita rasa khas dan bahan berkualitas.
            </p>

            <p>
                Kami mengutamakan penggunaan bahan segar setiap hari serta racikan 
                bumbu kacang yang dibuat dengan sepenuh hati dan dengan konsistensi rasa yang lezat.
            </p>

            <p>
                Kami berkomitmen untuk memberikan makanan yang 
                <span class="fw-bold text-success">sehat</span>, 
                <span class="fw-bold text-primary">lezat</span>, dan 
                <span class="fw-bold">terjangkau</span> untuk semua kalangan.
            </p>
        </div>

        <!-- Location Section -->
        <div class="card border-0 shadow-sm p-4" style="border-radius:15px; border-left: 5px solid #2d6a4f;">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <span style="font-size: 2rem;">📍</span>
                </div>
                <div>
                    <h5 class="fw-bold mb-1" style="color:#1b4332;">Lokasi Kami</h5>
                    <p class="mb-0 text-muted">
                        Jl. panggulan Jl. H. Abdul fatah, Pengasinan, <br>
                        Kec. sawangan, Kota depok, Jawa barat
                    </p>
                    <a href="https://www.google.com/maps/search/?api=1&query=Jl.+panggulan+Jl.+H.+Abdul+fatah+Pengasinan+Sawangan+Depok" 
                       target="_blank" 
                       class="btn btn-sm btn-outline-success mt-2" 
                       style="border-radius: 8px;">
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>

        <!-- Highlight Section -->
        <div class="row text-center mt-5">
            <div class="col-md-4 mb-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>🥬 Fresh</h5>
                    <small>Bahan selalu baru</small>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>🥜 Autentik</h5>
                    <small>Resep khas rumahan</small>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="p-3 bg-white shadow-sm rounded">
                    <h5>💚 Sehat</h5>
                    <small>Tanpa bahan berbahaya</small>
                </div>
            </div>
        </div>

    </div>
</div>

@endsectionS