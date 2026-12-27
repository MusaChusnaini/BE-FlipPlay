<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
    'title',
    'type',
    'genre',
    'total_episodes',
    'rating',
    'poster_url',
    'thumbnail_path',
    'synopsis',
];

    protected $casts = [
        'total_episodes' => 'integer',
        'rating' => 'float',
    ];

    // Relasi Many-to-Many: Satu media bisa dikoleksi oleh banyak user
    public function users()
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }
}
