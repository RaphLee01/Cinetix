@extends('layouts.app')
@section('title', 'Pesan Tiket')

@section('content')
<div class='auth-box card' style='max-width: 520px'>
    <h1>Pesan Tiket</h1>
    <p class='muted' style='margin-bottom: 20px'>Pilih jadwal dan jumlah tiket.</p>

    <form method='POST' action='{{ route('transactions.store') }}'>
        @csrf
        <label for='showtime_id'>Jadwal Tayang</label>
        <select id='showtime_id' name='showtime_id' required>
            <option value=''>-- Pilih jadwal --</option>
            @foreach ($showtimes as $s)
                <option value='{{ $s->id }}' @selected(old('showtime_id', $selected) == $s->id)>
                    {{ $s->movie->title }} | {{ \Carbon\Carbon::parse($s->show_date)->format('d M') }} {{ $s->show_time }} | Rp{{ number_format($s->price, 0, ',', '.') }} | sisa {{ $s->stock }}
                </option>
            @endforeach
        </select>

        <label for='quantity'>Jumlah Tiket</label>
        <input type='number' id='quantity' name='quantity' min='1' max='10' value='{{ old('quantity', 1) }}' required>

        <button type='submit' class='btn' style='width: 100%'>Buat Pesanan</button>
    </form>
</div>
@endsection