<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KosFasility extends Model
{
    protected $table = 'kos_fasilities';

    protected $fillable = [
        'kos_id', 'fasility'
    ];

    //protected $timestamps = false;

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }
}