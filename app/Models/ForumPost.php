<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumPost extends Model
{
    protected $fillable = ['forum_category_id', 'user_id', 'title', 'body', 'likes_count', 'replies_count', 'status'];

    protected function casts(): array
    {
        return ['likes_count' => 'integer', 'replies_count' => 'integer'];
    }

    public function category()
    {
        return $this->belongsTo(ForumCategory::class, 'forum_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(ForumReply::class);
    }
}
