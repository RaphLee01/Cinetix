@extends('layouts.app')
@section('title', $movie->title)

@section('content')
<div class='card' style='margin-bottom: 22px'>
    <div class='row' style='gap: 22px; flex-wrap: nowrap'>
        @if ($movie->poster_url)
            <img src='{{ $movie->poster_url }}' alt='Poster {{ $movie->title }}' style='width: 150px; height: 225px; object-fit: cover; border-radius: 10px; flex-shrink: 0'>
        @endif
        <div style='flex: 1'>
            <div class='row' style='justify-content: space-between; align-items: start'>
                <div>
                    <h1>{{ $movie->title }}</h1>
                    <p class='muted'>{{ $movie->genre }} &bull; {{ $movie->duration }} menit &bull; <span style='color: #fbbf24'>&#9733; {{ $movie->rating }}</span></p>
                </div>
                <span class='badge b-{{ $movie->status == 'now_showing' ? 'SUCCESS' : 'PENDING' }}'>
                    {{ $movie->status == 'now_showing' ? 'Sedang Tayang' : 'Akan Tayang' }}
                </span>
            </div>
            <p style='margin-top: 14px; line-height: 1.6'>{{ $movie->synopsis }}</p>
        </div>
    </div>
</div>

<h2>Jadwal Tayang</h2>
<div class='card table-wrap'>
    @if ($showtimes->isEmpty())
        <p class='muted'>Belum ada jadwal untuk film ini.</p>
    @else
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Jam</th><th>Studio</th><th>Harga</th><th>Sisa Kursi</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($showtimes as $s)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($s->show_date)->format('d M Y') }}</td>
                        <td>{{ $s->show_time }}</td>
                        <td>{{ $s->studio }}</td>
                        <td>Rp{{ number_format($s->price, 0, ',', '.') }}</td>
                        <td>{{ $s->stock }}</td>
                        <td>
                            @if ($s->stock > 0)
                                <a href='{{ route('transactions.create', ['showtime_id' => $s->id]) }}' class='btn btn-sm'>Pesan</a>
                            @else
                                <span class='badge b-FAILED'>Habis</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection