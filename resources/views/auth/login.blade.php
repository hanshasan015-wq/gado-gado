@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">

    <div class="card shadow-lg border-0 p-4" style="width: 400px; border-radius: 15px;">

        <!-- Title -->
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color:#1b4332;">Login</h3>
            <p class="text-muted">Masuk untuk mulai memesan</p>
        </div>

         @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <!-- Button -->
            <div class="d-grid">
                <button type="submit" class="btn text-white" 
                        style="background: linear-gradient(90deg, #2d6a4f, #1d3557);">
                    Login
                </button>
            </div>

            <!-- Register -->
            <div class="text-center mt-3">
                <small>
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-primary">Register</a>
                </small>
            </div>

        </form>

    </div>

</div>

@endsection