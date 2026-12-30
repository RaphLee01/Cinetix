@extends('layouts.app')
@section('title', 'E-Ticket')

@section('content')
@php $d = $trx->details->first(); @endphp
<div style='max-width: 420px; margin: 20px auto'>
    <div class='card' style='border: 2px dashed #a78bfa; text-align: center'>
        <div class='muted'>E-TICKET</div>
        <h1 style='margin: 8px 0'>{{ $d->showtime->movie->title }}</h1>
        <p class='muted'>{{ $d->showtime->studio }} &bull; {{ \Carbon\Carbon::parse($d->showtime->show_date)->format('d M Y') }} &bull; {{ $d->showtime->show_time }}</p>

        <div style='margin: 20px 0'>
            <div id='qrcode' style='display: inline-block; padding: 12px; background: #fff; border-radius: 10px'></div>
            <div style='font-weight: 800; letter-spacing: 3px; margin-top: 10px'>{{ $trx->ticket_code }}</div>
            <div class='muted'>Scan QR ini di pintu masuk</div>
        </div>

        <p>Pemesan: <strong>{{ $trx->user->name }}</strong></p>
        <p>Jumlah: <strong>{{ $d->quantity }} tiket</strong></p>
        <p>Total dibayar: <strong>Rp{{ number_format($trx->transaction_total, 0, ',', '.') }}</strong></p>
        <p style='margin-top: 12px'><span class='badge b-SUCCESS'>SUCCESS</span></p>
    </div>
        <p class='no-print' style='text-align: center; margin-top: 16px'>
        <button type='button' class='btn' onclick='window.print()'>Cetak / Download Tiket</button>
        <a href='{{ route('transactions.index') }}' class='btn btn-outline'>Kembali</a>
    </p>
</div>
<style>
    @media print {
        .navbar, footer, .alert, .no-print { display: none !important; }
        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
<script src='https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js'></script>
<script>
    new QRCode(document.getElementById('qrcode'), {
        text: '{{ $trx->ticket_code }}',
        width: 180,
        height: 180
    });
</script>
@endsection