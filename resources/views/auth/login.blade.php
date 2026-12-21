@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class='auth-box card'>
    <h1>Masuk</h1>
    <p class='muted' style='margin-bottom: 20px'>Masuk untuk memesan tiket.</p>

    <form method='POST' action='{{ route('login') }}'>
        @csrf
        <label for='email'>Email</label>
        <input type='email' id='email' name='email' value='{{ old('email') }}' placeholder='contoh@email.com' required autofocus>

        <label for='password'>Password</label>
        <input type='password' id='password' name='password' placeholder='Masukkan password' required>

        <button type='submit' class='btn' style='width: 100%'>Login</button>
    </form>

    <p class='muted' style='margin-top: 16px; text-align: center'>
        Belum punya akun? <a href='{{ route('register') }}' style='color: #a78bfa'>Daftar</a>
    </p>
</div>
@endsection