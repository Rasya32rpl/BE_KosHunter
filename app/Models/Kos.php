<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
        'user_id', 'name', 'address', 'price_per_month', 'gender', 'description', 'total_rooms', 'available_rooms'
    ];

    // Hapus public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fasilities()
    {
        return $this->hasMany(KosFasility::class, 'kos_id');
    }

    public function images()
    {
        return $this->hasMany(KosImage::class, 'kos_id');
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'kos_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'kos_id');
    }

}