@extends('layouts.app')
@section('title', 'Pesanan')

@section('content')
<div class='row' style='justify-content: space-between; align-items: center; margin-bottom: 18px'>
    <h1>Pesanan {{ Auth::user()->isAdmin() ? '(Semua Pengguna)' : 'Saya' }}</h1>
    <a href='{{ route('transactions.create') }}' class='btn'>+ Tambah Transaksi</a>
</div>

<div class='card' style='margin-bottom: 20px'>
    <div class='muted'>Nilai Transaksi Berhasil</div>
    <div style='font-size: 30px; font-weight: 800; color: #4ade80'>Rp{{ number_format($successfulTotal, 0, ',', '.') }}</div>
    <div class='muted'>Hanya transaksi berstatus SUCCESS yang dijumlahkan.</div>
</div>

<div class='card table-wrap'>
    @if ($transactions->isEmpty())
        <p class='muted'>Belum ada transaksi.</p>
    @else
        <table>
            <thead>
                <tr><th>Kode</th><th>Pemesan</th><th>Film dan Jadwal</th><th>Jumlah</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($transactions as $t)
                    <tr>
                        <td>{{ $t->ticket_code }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>
                            @foreach ($t->details as $d)
                                <div>{{ $d->showtime->movie->title }}</div>
                                <div class='muted'>{{ \Carbon\Carbon::parse($d->showtime->show_date)->format('d M Y') }} {{ $d->showtime->show_time }}</div>
                            @endforeach
                        </td>
                        <td>{{ $t->details->sum('quantity') }} tiket</td>
                        <td>Rp{{ number_format($t->transaction_total, 0, ',', '.') }}</td>
                        <td><span class='badge b-{{ $t->transaction_status }}'>{{ $t->transaction_status }}</span></td>
                        <td>
                            @if ($t->transaction_status === 'PENDING')
                                <div class='row'>
                                    <a href='{{ route('transactions.pay', $t->id) }}' class='btn btn-sm btn-green'>Bayar</a>
                                    <form method='POST' action='{{ route('transactions.update-status', $t->id) }}' onsubmit="return confirm('Yakin mau batalkan pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type='hidden' name='status' value='FAILED'>
                                        <button type='submit' class='btn btn-sm btn-red'>Batalkan</button>
                                    </form>
                                </div>
                            @elseif ($t->transaction_status === 'SUCCESS')
                                <a href='{{ route('transactions.ticket', $t->id) }}' class='btn btn-sm btn-outline'>E-Ticket</a>
                            @else
                                <span class='muted'>-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection