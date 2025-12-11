<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = [
        'user_id',
        'file',
        'type'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
