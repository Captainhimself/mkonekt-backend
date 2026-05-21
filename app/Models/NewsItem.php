<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    protected $fillable = ['slug', 'title', 'summary', 'body', 'category', 'image_url', 'youtube_url', 'published_at', 'status'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }
}
