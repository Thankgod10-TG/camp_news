<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
        use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'moderation_status',
        'title',
        'body',
        'slug',
        'featured_image',
        'status',
        'is_published',
        'published_at',
        'is_featured',
        'views',
        'likes',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function likes()
{
    return $this->hasMany(PostLike::class);
}
}
