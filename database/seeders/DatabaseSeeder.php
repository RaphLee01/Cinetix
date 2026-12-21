<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin CineTix', 'email' => 'admin@cinetix.test',
            'password' => Hash::make('password123'), 'role' => 'admin',
        ]);
        User::create([
            'name' => 'Mahasiswa Demo', 'email' => 'user@cinetix.test',
            'password' => Hash::make('password123'), 'role' => 'user',
        ]);

        // [judul, genre, durasi, rating, status, sinopsis]
        $movies = [
            ['Galaksi Terakhir', 'Sci-Fi', 128, 8.4, 'now_showing', 'Seorang pilot muda harus menyelamatkan koloni manusia terakhir di tepi galaksi.'],
            ['Bayangan Senja', 'Thriller', 112, 7.9, 'now_showing', 'Seorang detektif memburu pelaku yang selalu muncul saat matahari terbenam.'],
            ['Pulang ke Desa', 'Drama', 105, 8.1, 'now_showing', 'Kisah anak rantau yang kembali ke kampung halaman dan menemukan rahasia keluarga.'],
            ['Petualangan Si Kancil', 'Animasi', 95, 7.6, 'now_showing', 'Kancil dan sahabat-sahabatnya menjaga hutan dari penebang serakah.'],
            ['Samudra Merah', 'Aksi', 134, 8.0, 'coming_soon', 'Misi penyelamatan di tengah badai membawa tim khusus ke dasar samudra.'],
            ['Kota Tanpa Nama', 'Misteri', 118, 7.7, 'coming_soon', 'Sebuah kota menghilang dari peta, dan hanya satu orang yang mengingatnya.'],
        ];

        foreach ($movies as [$title, $genre, $duration, $rating, $status, $synopsis]) {
            $movie = Movie::create([
                'title' => $title, 'genre' => $genre, 'duration' => $duration,
                'rating' => $rating, 'status' => $status, 'synopsis' => $synopsis,
                'release_date' => now()->toDateString(),
            ]);

            if ($status === 'now_showing') {
                foreach (['13:00', '16:30', '19:45'] as $jam) {
                    Showtime::create([
                        'movie_id' => $movie->id, 'studio' => 'Studio 1',
                        'show_date' => now()->addDay()->toDateString(), 'show_time' => $jam,
                        'price' => 50000, 'capacity' => 30, 'stock' => 30,
                    ]);
                }
            }
        }

        // Jadwal khusus skenario praktikum: harga Rp12.000, stok awal 5
        $uji = Movie::create([
            'title' => 'Film Uji Praktikum', 'genre' => 'Uji', 'duration' => 60,
            'rating' => 5.0, 'status' => 'now_showing',
            'synopsis' => 'Film khusus untuk menguji perubahan status transaksi.',
            'release_date' => now()->toDateString(),
        ]);
        Showtime::create([
            'movie_id' => $uji->id, 'studio' => 'Studio Uji',
            'show_date' => now()->addDay()->toDateString(), 'show_time' => '10:00',
            'price' => 12000, 'capacity' => 5, 'stock' => 5,
        ]);
    }
}