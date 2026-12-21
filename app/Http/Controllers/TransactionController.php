<?php

namespace App\Http\Controllers;

use App\Models\Showtime;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class TransactionController extends Controller
{
    // Admin melihat semua transaksi, user hanya miliknya sendiri
    private function scope()
    {
        $user = Auth::user();

        return Transaction::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));
    }

    // Daftar transaksi + ringkasan Nilai Transaksi Berhasil
    public function index()
    {
        $transactions = $this->scope()
            ->with('user', 'details.showtime.movie')
            ->latest()
            ->get();

        // Hanya status SUCCESS yang dijumlahkan
        $successfulTotal = $this->scope()
            ->where('transaction_status', 'SUCCESS')
            ->sum('transaction_total');

        return view('transactions.index', compact('transactions', 'successfulTotal'));
    }

    // Form pemesanan
    public function create(Request $request)
    {
        $showtimes = Showtime::with('movie')
            ->where('stock', '>', 0)
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get();

        return view('transactions.create', [
            'showtimes' => $showtimes,
            'selected'  => $request->showtime_id,
        ]);
    }

    // Simpan pesanan baru: kursi dikurangi, status PENDING
    public function store(Request $request)
    {
        $data = $request->validate([
            'showtime_id' => ['required', 'exists:showtimes,id'],
            'quantity'    => ['required', 'integer', 'min:1', 'max:10'],
        ], [
            'showtime_id.required' => 'Pilih jadwal tayang.',
            'quantity.required'    => 'Jumlah tiket wajib diisi.',
            'quantity.min'         => 'Minimal 1 tiket.',
            'quantity.max'         => 'Maksimal 10 tiket per pesanan.',
        ]);

        try {
            DB::transaction(function () use ($data) {
                // lockForUpdate: kunci baris agar tidak dipesan bersamaan
                $showtime = Showtime::lockForUpdate()->findOrFail($data['showtime_id']);

                if ($showtime->stock < $data['quantity']) {
                    throw new RuntimeException('Kursi tidak cukup. Sisa kursi: ' . $showtime->stock);
                }

                $showtime->decrement('stock', $data['quantity']);

                $total = $showtime->price * $data['quantity'];

                $trx = Transaction::create([
                    'user_id'            => Auth::id(),
                    'ticket_code'        => 'TKT-' . Str::upper(Str::random(8)),
                    'transaction_total'  => $total,
                    'transaction_status' => 'PENDING',
                ]);

                $trx->details()->create([
                    'showtime_id' => $showtime->id,
                    'quantity'    => $data['quantity'],
                    'price'       => $showtime->price,
                    'subtotal'    => $total,
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()])->withInput();
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Pesanan dibuat dengan status PENDING. Silakan lakukan pembayaran.');
    }

    // Halaman pembayaran (simulasi), hanya untuk transaksi PENDING
    public function pay($id)
    {
        $trx = $this->scope()->with('details.showtime.movie')->findOrFail($id);

        if ($trx->transaction_status !== 'PENDING') {
            return redirect()->route('transactions.index')
                ->withErrors(['status' => 'Transaksi ini sudah final dan tidak dapat dibayar.']);
        }

        return view('transactions.pay', compact('trx'));
    }

    // Ubah status: hanya dari PENDING menjadi SUCCESS (bayar) atau FAILED (batal)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:SUCCESS,FAILED'],
        ]);

        try {
            // Satu paket kerja: jika ada yang gagal, semuanya dibatalkan
            DB::transaction(function () use ($request, $id) {
                $trx = $this->scope()->with('details')->lockForUpdate()->findOrFail($id);

                // Status final tidak boleh diubah lagi
                if ($trx->transaction_status !== 'PENDING') {
                    throw new RuntimeException('Status sudah final dan tidak dapat diubah lagi.');
                }

                // Kembalikan kursi hanya untuk FAILED
                if ($request->status === 'FAILED') {
                    foreach ($trx->details as $detail) {
                        $showtime = Showtime::withTrashed()->lockForUpdate()->find($detail->showtime_id);

                        if (! $showtime) {
                            throw new RuntimeException('Jadwal tidak ditemukan. Pembaruan dibatalkan.');
                        }

                        if ($showtime->stock + $detail->quantity > $showtime->capacity) {
                            throw new RuntimeException('Stok melebihi kapasitas. Pembaruan dibatalkan.');
                        }

                        $showtime->increment('stock', $detail->quantity);
                    }
                }

                // Simpan status. transaction_total TIDAK diubah
                $trx->update(['transaction_status' => $request->status]);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        // Bayar berhasil: langsung ke E-Ticket (QR). Dibatalkan: kembali ke daftar.
        if ($request->status === 'SUCCESS') {
            return redirect()->route('transactions.ticket', $id)
                ->with('success', 'Pembayaran berhasil! Tunjukkan QR ini di bioskop.');
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Pesanan dibatalkan. Kursi sudah dikembalikan.');
    }

    // E-Ticket: hanya untuk transaksi SUCCESS
    public function ticket($id)
    {
        $trx = $this->scope()->with('user', 'details.showtime.movie')->findOrFail($id);

        abort_unless($trx->transaction_status === 'SUCCESS', 403, 'E-ticket hanya tersedia untuk transaksi SUCCESS.');

        return view('transactions.ticket', compact('trx'));
    }
}