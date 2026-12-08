@extends('frame07.layout')

@section('title', 'FRAME.07 // Login')

@section('content')
<section class="poster-card" style="max-width: 480px; margin: 2rem auto;">
    <h2>LOGIN // FRAME.07</h2>
    <p style="margin-bottom: 1rem; opacity: 0.85;">Masuk sebagai User atau Admin Studio.</p>

    <form action="{{ route('login.post') }}" method="POST" class="form-grid" style="grid-template-columns: 1fr;">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh: user@frame07.id" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn">MASUK SEKARANG</button>
    </form>

    <p style="margin-top: 1rem; font-size: 0.9rem;">
        Belum punya akun? <a href="{{ route('register') }}" style="color: #fda4af;">Daftar di sini</a>
    </p>
</section>
@endsection