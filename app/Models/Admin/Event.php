<?php

namespace App\Models\Admin;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
        use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'image',
        'location',
        'event_link',
        'event_date',
        'start_time',
        'end_time',
        'registration_deadline',
        'organizer',
        'max_attendees',
        'visibility',
        'status',
        'is_featured',
        'is_published',
        'ai_status',
        'views',
    ];

    protected $casts = [
        'event_date' => 'date',
        'registration_deadline' => 'datetime',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    /**
     * Event creator
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
