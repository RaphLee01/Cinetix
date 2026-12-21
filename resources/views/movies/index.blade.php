@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<h1>Temukan Film</h1>
<p class='muted' style='margin-bottom: 18px'>Cari film yang sedang tayang dan pesan tiketmu.</p>

<form method='GET' action='{{ route('home') }}' class='row' style='margin-bottom: 14px'>
    <input type='text' name='q' value='{{ request('q') }}' placeholder='Cari judul film...' style='max-width: 360px; margin-bottom: 0'>
    <button type='submit' class='btn'>Cari</button>
</form>

<div class='row filters' style='margin-bottom: 22px'>
    <a href='{{ route('home') }}' class='{{ request('status') ? '' : 'active' }}'>Semua</a>
    <a href='{{ route('home', ['status' => 'now_showing']) }}' class='{{ request('status') == 'now_showing' ? 'active' : '' }}'>Sedang Tayang</a>
    <a href='{{ route('home', ['status' => 'coming_soon']) }}' class='{{ request('status') == 'coming_soon' ? 'active' : '' }}'>Akan Tayang</a>
</div>

@if ($movies->isEmpty())
    <div class='card muted'>Film tidak ditemukan.</div>
@else
    <div class='grid'>
        @foreach ($movies as $movie)
            <a href='{{ route('movies.show', $movie) }}' class='movie'>
                @if ($movie->poster_url)
                    <img src='{{ $movie->poster_url }}' alt='Poster {{ $movie->title }}' style='width: 100%; height: 280px; object-fit: cover; display: block'>
                @else
                    <div class='poster' style='background: linear-gradient(160deg, hsl({{ $movie->id * 47 }}, 60%, 38%), hsl({{ $movie->id * 47 + 60 }}, 55%, 18%))'>
                        {{ strtoupper(substr($movie->title, 0, 1)) }}
                    </div>
                @endif
                <div class='movie-body'>
                    <div class='movie-title'>{{ $movie->title }}</div>
                    <div class='muted'>{{ $movie->genre }} &bull; {{ $movie->duration }} mnt</div>
                    <div style='margin-top: 6px; color: #fbbf24; font-size: 14px'>&#9733; {{ $movie->rating }}</div>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection