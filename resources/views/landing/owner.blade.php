@extends('layouts.app')

@section('content')

<div class="row justify-content-center animate__animated animate__fadeIn">
    <div class="col-md-10">

        <!-- [SECTION] Header Profil -->
        <div class="text-center mb-5 p-5 rounded-4 shadow-sm" 
             style="background: linear-gradient(135deg, rgba(45,106,79,0.1), rgba(29,53,87,0.1)); border: 1px solid rgba(45,106,79,0.1);">

            <h2 class="fw-bold" style="color:#1b4332; letter-spacing: 1px;">
                Profil Pemilik 👩‍🍳
            </h2>
            <div class="mx-auto mt-2" style="width: 60px; height: 4px; background: #2d6a4f; border-radius: 10px;"></div>
            <p class="text-muted mt-3 fs-5">
                Mengenal lebih dekat sosok di balik kelezatan Gado-Gado Bu Nurseha
            </p>
        </div>

        <!-- [SECTION] Card Konten Profil -->
        <div class="card border-0 shadow p-4 p-lg-5" style="border-radius:20px;">
            <div class="row align-items-center">

                <!-- FOTO -->
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <div class="position-relative d-inline-block">
                        <img src="{{ asset('img/6.jpeg') }}" 
                             alt="Bu Nurseha"
                             class="img-fluid rounded-circle shadow-lg"
                             style="width: 250px; height: 250px; object-fit: cover; border: 5px solid #fff;">
                        
                        <span class="position-absolute bottom-0 end-0 bg-success text-white px-3 py-2 rounded-pill shadow-sm fw-bold" style="font-size: 0.8rem;">
                            Pemilik UMKM
                        </span>
                    </div>
                </div>

                <!-- DESKRIPSI -->
                <div class="col-md-8 ps-md-5">
                    <h3 class="fw-bold mb-1" style="color: #1d3557;">Bu Nurseha</h3>
                    <p class="text-success fw-semibold mb-4">Pengusaha UMKM Kuliner Tradisional</p>

                    <div class="profile-text" style="line-height: 1.8; color: #444;">
                        <p>
                            Seorang Ibu serba bisa yang telah berdedikasi untuk selalu menjaga konsistensi
                            resep bumbu kacang yang menjadi ciri khas utama Gado-Gado Bu Nurseha.
                        </p>

                        <p>
                            Dengan prinsip <strong>"Bahan fresh, Harga pas, Rasa pas, Pelanggan puas"</strong>, beliau secara pribadi memastikan 
                            setiap bahan baku yang digunakan adalah sayuran fresh dan kacang tanah pilihan 
                            untuk menjaga standar rasa yang autentik, sehat, dan higienis.
                        </p>

                        <!-- Quote/Kutipan Singkat -->
                        <div class="mt-4 p-3 bg-light border-start border-4 border-success rounded-end">
                            <p class="mb-0 fst-italic">
                                "Kalau bagi saya memasak atau mambuat gado gado itu selain hobi masak juga ada rasa ingin agar konsumen lebih menikmati rasa yg lebih nikmat untuk makan nasi atau lontong sama gado gado saya."
                            </p>
                        </div>

                        <!-- [TAMBAHAN] Informasi WhatsApp -->
                        <div class="mt-4">
                            <p class="mb-2 fw-bold text-muted small text-uppercase">Hubungi Pemilik Langsung:</p>
                            <div class="d-flex align-items-center">
                                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm border" style="width: 45px; height: 45px;">
                                        <!-- Menggunakan Logo SVG WhatsApp Resmi -->
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="Logo WhatsApp" style="width: 28px; height: 28px;">
                                    </div>
                                    <div class="ms-3">
                                        <h5 class="mb-0 fw-bold" style="color: #1b4332;">0813-8036-2315 "hanya contoh"</h5>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- [FOOTER ACTION] Navigasi Kembali -->
        <div class="text-center mt-5">
            <a href="/" class="text-decoration-none text-muted fw-bold">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

@endsection