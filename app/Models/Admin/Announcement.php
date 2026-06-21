<?php

namespace App\Models\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
        protected $fillable = [
        'user_id',
        'title',
        'body',
        'image',
        'slug',
        'category_id',
        'status',
        'is_published',
        'published_at',
        'expires_at',
    ];


        protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

        public function user()
    {
        return $this->belongsTo(User::class);
    }
        public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
