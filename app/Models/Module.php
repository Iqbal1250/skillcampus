<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'type',
        'content_url',
        'order_index',
        'duration',
        'is_required'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function progressTrackers()
    {
        return $this->hasMany(ProgressTracker::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('is_completed', 'completed_at')
            ->withTimestamps();
    }

}
