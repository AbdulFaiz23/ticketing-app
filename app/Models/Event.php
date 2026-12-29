<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'user_id', 'kategori_id', 'judul', 'deskripsi',
        'lokasi', 'tanggal_waktu', 'gambar',
    ];

    protected $casts = ['tanggal_waktu' => 'datetime'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    // dipakai di view sebagai $event->gambar_url
    public function getGambarUrlAttribute()
    {
        $default = 'https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp';

        if (! $this->gambar) {
            return $default;
        }

        if (str_starts_with($this->gambar, 'http')) {
            return $this->gambar;
        }

        $lokasi = [
            $this->gambar,
            'images/events/'.basename($this->gambar),
            'storage/'.$this->gambar,
        ];

        foreach ($lokasi as $path) {
            if (is_file(public_path($path))) {
                return asset($path);
            }
        }

        return $default;
    }
}
