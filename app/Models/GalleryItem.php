<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['title', 'caption', 'type', 'url', 'thumbnail_url', 'event_date', 'status'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
}
