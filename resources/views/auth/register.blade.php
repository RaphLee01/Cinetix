@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class='auth-box card'>
    <h1>Buat Akun</h1>
    <p class='muted' style='margin-bottom: 20px'>Daftar gratis untuk mulai memesan tiket.</p>

    <form method='POST' action='{{ route('register') }}'>
        @csrf
        <label for='name'>Nama Lengkap</label>
        <input type='text' id='name' name='name' value='{{ old('name') }}' required autofocus>

        <label for='email'>Email</label>
        <input type='email' id='email' name='email' value='{{ old('email') }}' required>

        <label for='password'>Password (minimal 6 karakter)</label>
        <input type='password' id='password' name='password' required>

        <label for='password_confirmation'>Ulangi Password</label>
        <input type='password' id='password_confirmation' name='password_confirmation' required>

        <button type='submit' class='btn' style='width: 100%'>Daftar</button>
    </form>

    <p class='muted' style='margin-top: 16px; text-align: center'>
        Sudah punya akun? <a href='{{ route('login') }}' style='color: #a78bfa'>Login</a>
    </p>
</div>
@endsection