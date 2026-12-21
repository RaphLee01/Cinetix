@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
@php $d = $trx->details->first(); @endphp
<div class='auth-box card' style='max-width: 520px'>
    <h1>Pembayaran</h1>
    <p class='muted' style='margin-bottom: 18px'>Kode pesanan: {{ $trx->ticket_code }}</p>

    <div style='margin-bottom: 18px; line-height: 1.8'>
        <div><strong>{{ $d->showtime->movie->title }}</strong></div>
        <div class='muted'>{{ $d->showtime->studio }} &bull; {{ \Carbon\Carbon::parse($d->showtime->show_date)->format('d M Y') }} &bull; {{ $d->showtime->show_time }}</div>
        <div>{{ $d->quantity }} tiket x Rp{{ number_format($d->price, 0, ',', '.') }}</div>
        <div style='font-size: 22px; font-weight: 800; color: #4ade80'>Total Rp{{ number_format($trx->transaction_total, 0, ',', '.') }}</div>
    </div>

    <form method='POST' action='{{ route('transactions.update-status', $trx->id) }}'>
        @csrf
        @method('PATCH')
        <input type='hidden' name='status' value='SUCCESS'>

        <label for='metode'>Metode Pembayaran</label>
        <select id='metode' name='metode'>
            <option>QRIS</option>
            <option>Transfer Bank</option>
            <option>E-Wallet</option>
        </select>

        <button type='submit' class='btn btn-green' style='width: 100%'>Bayar Sekarang</button>
    </form>

    <form method='POST' action='{{ route('transactions.update-status', $trx->id) }}' style='margin-top: 10px'>
        @csrf
        @method('PATCH')
        <input type='hidden' name='status' value='FAILED'>
        <button type='submit' class='btn btn-red' style='width: 100%'>Batalkan Pesanan</button>
    </form>
</div>
@endsection