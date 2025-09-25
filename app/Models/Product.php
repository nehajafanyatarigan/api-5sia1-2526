<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Storange;
use illuminate\Database\Eloquent\casts\Attribute;
use illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //izinkan semua kolom diisi secara massal (mass assignment)
    protected $guarded = [];

    // format data saat di panggil
    protected $casts = [
        'is_availabel' =>'boolean',
    ];

    // sembunyikan kolom tertentu
    protected $hidden = ['image-path'];

    //sisipkan data baru pada objek produk
    protected $appends = ['image-url'];
    //format alamat gambar menjadi url
    //use illuminate\Database\Eloquent\Casts\Attribute;
    public function imageUrl(): Attribute
    {
        // use illuminate\Support\Facades\Storage;
        return Attribute::make(
            // format data saat di panggil dari database
            //ternary(short) if untuk memeriksa kolom image_path
            get: fn () => $this->image_path
                                ? Storage::disk('public')
                                ->url($this->image_path),
                                // return null jika tidak ada
                                : null,
            // set: format data yang akan disimpan ke database
        );
    }
    //  ini sambungannya...
    //use illuminate\Database\Eloquent\Relations\
    public function user(): BelongsTo
    {
        return $this->belongsTo(User:: class);
    }
}
