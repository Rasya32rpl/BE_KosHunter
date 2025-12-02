<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books'; // Ubah dari kos_hunter_books ke books

    protected $fillable = [
        'kos_id', 'user_id', 'start_date', 'end_date', 'status'
    ];

    //protected $timestamps = false;

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}   