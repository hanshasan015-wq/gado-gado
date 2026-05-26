@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">

    <div class="card shadow-lg border-0 p-4" style="width: 420px; border-radius: 15px;">

        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color:#1b4332;">Register</h3>
            <p class="text-muted">Buat akun untuk mulai memesan</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" class="form-control" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required>
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Masukkan alamat lengkap" required>{{ old('address') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn text-white"
                    style="background: linear-gradient(90deg, #2d6a4f, #1d3557);">
                    Register
                </button>
            </div>

            <div class="text-center mt-3">
                <small>
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-primary">Login</a>
                </small>
            </div>

        </form>

    </div>

</div>

@endsection