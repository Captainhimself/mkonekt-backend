<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MchongoEntry extends Model
{
    protected $fillable = ['user_id', 'campaign_id', 'answers', 'score', 'status', 'is_winner', 'admin_note'];

    protected function casts(): array
    {
        return ['answers' => 'array', 'score' => 'integer', 'is_winner' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
