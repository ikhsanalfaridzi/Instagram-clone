<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes, HasFactory;

    // 1. Tentukan apa yang boleh diisi
    protected $fillable = [
        'user_id',
        'image',
        'video',
        'caption',
    ];

    // 2. Buat relasi: Post ini milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}