<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews'; // Ubah dari kos_hunter_reviews ke reviews

    protected $fillable = [
        'kos_id', 'user_id', 'comment'
    ];

    //protected $timestamps = false;

    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ownerReply()
    {
        return $this->hasOne(ReviewOwner::class, 'review_id');
    }
}