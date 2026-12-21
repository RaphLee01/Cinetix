<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Movie extends Model
{
    protected $guarded = [];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    // Alamat gambar poster, atau null jika file belum ada
    public function getPosterUrlAttribute(): ?string
    {
        $file = 'posters/' . Str::slug($this->title) . '.svg';

        return file_exists(public_path($file)) ? asset($file) : null;
    }
}