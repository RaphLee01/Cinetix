<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionCreateTest extends TestCase
{
    use RefreshDatabase;

    // Data uji: 1 user, 1 jadwal (harga 12.000, kursi 5)
    private function siapkan(): array
    {
        $user = User::factory()->create();

        $movie = Movie::create([
            'title' => 'Film Tes', 'genre' => 'Uji', 'duration' => 60,
            'rating' => 5, 'status' => 'now_showing',
        ]);

        $showtime = Showtime::create([
            'movie_id' => $movie->id, 'studio' => 'Studio Uji',
            'show_date' => now()->addDay()->toDateString(), 'show_time' => '10:00',
            'price' => 12000, 'capacity' => 5, 'stock' => 5,
        ]);

        return [$user, $showtime];
    }

    private function pesan(User $user, Showtime $showtime, int $qty = 2): Transaction
    {
        $this->actingAs($user)->post('/transactions', [
            'showtime_id' => $showtime->id,
            'quantity'    => $qty,
        ]);

        return Transaction::latest('id')->first();
    }

    private function ubahStatus(User $user, Transaction $trx, string $status)
    {
        return $this->actingAs($user)->patch('/transactions/' . $trx->id . '/status', [
            'status' => $status,
        ]);
    }

    public function test_pesanan_baru_berstatus_pending_dan_kursi_berkurang(): void
    {
        [$user, $showtime] = $this->siapkan();

        $trx = $this->pesan($user, $showtime);

        $this->assertEquals('PENDING', $trx->transaction_status);
        $this->assertEquals(24000, $trx->transaction_total);
        $this->assertEquals(3, $showtime->fresh()->stock);
    }

    public function test_failed_mengembalikan_kursi_dan_total_tetap_tersimpan(): void
    {
        [$user, $showtime] = $this->siapkan();
        $trx = $this->pesan($user, $showtime);

        $this->ubahStatus($user, $trx, 'FAILED');

        $this->assertEquals('FAILED', $trx->fresh()->transaction_status);
        $this->assertEquals(5, $showtime->fresh()->stock);
        $this->assertEquals(24000, $trx->fresh()->transaction_total);

        $this->actingAs($user)->get('/transactions')->assertViewHas('successfulTotal', 0);
    }

    public function test_success_masuk_ringkasan_dan_kursi_tetap_berkurang(): void
    {
        [$user, $showtime] = $this->siapkan();
        $trx = $this->pesan($user, $showtime);

        $this->ubahStatus($user, $trx, 'SUCCESS');

        $this->assertEquals('SUCCESS', $trx->fresh()->transaction_status);
        $this->assertEquals(3, $showtime->fresh()->stock);

        $this->actingAs($user)->get('/transactions')
            ->assertViewHas('successfulTotal', 24000)
            ->assertSee('Rp24.000');
    }

    public function test_status_final_tidak_dapat_diubah_lagi(): void
    {
        [$user, $showtime] = $this->siapkan();
        $trx = $this->pesan($user, $showtime);

        $this->ubahStatus($user, $trx, 'SUCCESS');
        $respon = $this->ubahStatus($user, $trx, 'FAILED');

        $respon->assertSessionHasErrors('status');
        $this->assertEquals('SUCCESS', $trx->fresh()->transaction_status);
        $this->assertEquals(3, $showtime->fresh()->stock);
    }

    public function test_failed_dua_kali_tidak_mengembalikan_kursi_dua_kali(): void
    {
        [$user, $showtime] = $this->siapkan();
        $trx = $this->pesan($user, $showtime);

        $this->ubahStatus($user, $trx, 'FAILED');
        $this->ubahStatus($user, $trx, 'FAILED');

        $this->assertEquals(5, $showtime->fresh()->stock);
    }

    public function test_bayar_sukses_mengarah_ke_e_ticket(): void
    {
        [$user, $showtime] = $this->siapkan();
        $trx = $this->pesan($user, $showtime);

        $this->actingAs($user)->get('/transactions/' . $trx->id . '/pay')->assertOk();

        $this->ubahStatus($user, $trx, 'SUCCESS')
            ->assertRedirect('/transactions/' . $trx->id . '/ticket');

        $this->actingAs($user)->get('/transactions/' . $trx->id . '/ticket')
            ->assertOk()
            ->assertSee($trx->ticket_code);
    }

    public function test_e_ticket_tidak_tersedia_untuk_transaksi_pending(): void
    {
        [$user, $showtime] = $this->siapkan();
        $trx = $this->pesan($user, $showtime);

        $this->actingAs($user)->get('/transactions/' . $trx->id . '/ticket')->assertForbidden();
    }

    public function test_tamu_yang_belum_login_diarahkan_ke_login(): void
    {
        $this->get('/transactions')->assertRedirect('/login');
    }
}