<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'role', 'location', 'message', 'video_url', 'avatar_url', 'status'];
}
