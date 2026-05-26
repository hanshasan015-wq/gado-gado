<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gado-Gado Bu Nurseha</title>

    <!-- [IMPORT] Sumber Daya Eksternal -->
    <!-- Google Font: Poppins digunakan sebagai font utama untuk kesan modern dan bersih -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5: Framework CSS utama untuk layouting dan komponen responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- [STYLE] Custom CSS -->
    <style>
        /* Konfigurasi Dasar Body */
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        /* 
           Navbar Styling 
           Menggunakan linear gradient untuk identitas visual yang profesional 
        */
        .navbar {
            background: linear-gradient(90deg, #2d6a4f, #1d3557);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar a {
            color: white !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar a:hover {
            opacity: 0.8;
            transform: scale(1.05); /* Sedikit membesar saat hover */
        }

        /* 
           Hero Section 
           Area utama landing page untuk menarik perhatian pengguna 
        */
        .hero {
            padding: 80px 20px;
            background: linear-gradient(135deg, rgba(45,106,79,0.1), rgba(29,53,87,0.1));
            border-radius: 20px;
            text-align: center;
        }

        .hero h1 {
            font-weight: 700;
            color: #1b4332;
        }

        .hero p {
            color: #555;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Tombol Custom: Mengikuti tema warna hijau gelap (Dark Green) */
        .btn-primary-custom {
            background: #2d6a4f;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background: #1b4332;
            color: white;
            box-shadow: 0 4px 15px rgba(45,106,79,0.3);
        }

        /* 
           Feature Card 
           Digunakan untuk menampilkan keunggulan layanan/produk 
        */
        .feature-card {
            border: none;
            border-radius: 15px;
            padding: 30px;
            background: white;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px); /* Efek melayang */
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .icon {
            font-size: 40px;
            margin-bottom: 15px;
            display: block;
        }

        /* Footer: Area informasi hak cipta di bagian paling bawah */
        footer {
            background: #1d3557;
            color: white;
            padding: 30px;
            text-align: center;
            margin-top: 60px;
        }
    </style>
</head>
<body>

    <!-- [NAVBAR] Navigasi Utama -->
    <nav class="navbar navbar-expand-lg px-4 sticky-top">
        <div class="container-fluid">
            <!-- Brand / Logo -->
            <a class="navbar-brand text-white fw-bold" href="/">
                🥗 Gado-Gado Bu Nurseha
            </a>

            <!-- Link Navigasi: Mengarah ke route-route Laravel -->
            <div class="ms-auto d-flex align-items-center">
                <a href="/" class="mx-2 d-none d-md-block">Home</a>
                <a href="/about" class="mx-2 d-none d-md-block">Tentang</a>
                <a href="/owner" class="mx-2 d-none d-md-block">Profil</a>
                
                <!-- Fitur Otentikasi -->
                <div class="ms-3 border-start ps-3">
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light mx-1">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light mx-1">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- [MAIN CONTENT] Area Konten Dinamis -->
    <main class="container mt-5 mb-5" style="min-height: 70vh;">
        {{-- 
           Directive @yield('content') adalah placeholder. 
           Isi dari halaman lain (seperti welcome.blade.php) akan disuntikkan di sini. 
        --}}
        @yield('content')
    </main>

    <!-- [FOOTER] Informasi Copyright -->
    <footer>
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} <strong>Gado-Gado Bu Nurseha</strong>. Seluruh Hak Cipta Dilindungi.</p>
            <small class="text-white-50">Cita Rasa Tradisional, Kualitas Terjamin.</small>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle (Opsional: Jika nanti butuh Dropdown atau Modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>