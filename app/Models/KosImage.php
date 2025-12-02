<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KosImage extends Model
{
    protected $table = 'kos_image'; // Ubah dari kos_hunter_kos_image ke kos_image

    protected $fillable = [
        'kos_id', 'file'
    ];

    //protected $timestamps = false;

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }
}