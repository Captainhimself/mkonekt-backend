<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'slug', 'name', 'summary', 'body', 'stage', 'official_activity', 'cross_activity', 'image_url', 'status', 'sort_order',
    ];
}
