@extends('frame07.layout')

@section('title', 'FRAME.07 // Daftar Akun')

@section('content')
<section class="poster-card" style="max-width: 480px; margin: 2rem auto;">
    <h2>REGISTER // AKUN BARU</h2>

    <form action="{{ route('register.post') }}" method="POST" class="form-grid" style="grid-template-columns: 1fr;">
        @csrf
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label for="password">Password (min. 6 karakter)</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Ulangi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn">DAFTAR AKUN</button>
    </form>

    <p style="margin-top: 1rem; font-size: 0.9rem;">
        Sudah punya akun? <a href="{{ route('login') }}" style="color: #fda4af;">Login di sini</a>
    </p>
</section>
@endsection