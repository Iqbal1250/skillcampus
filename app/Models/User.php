<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'role',
        'status_account',
        'profile_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // RELATIONS
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_user')
        ->withTimestamps();
    }
    
    public function tutorProfile()
    {
        return $this->hasOne(TutorProfile::class, 'tutor_id');
    }

    public function enrollments() 
    {
        return $this->belongsToMany(Course::class, 'course_user');
    }

    public function quizResults()
    {
        return $this->hasMany(QuizResult::class, 'user_id');
    }

    public function progressTrackers()
    {
        return $this->hasMany(ProgressTracker::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function forums()
    {
        return $this->hasMany(Forum::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function modules()
    {
        return $this->belongsToMany(Module::class)
            ->withPivot('is_completed', 'completed_at')
            ->withTimestamps();
    }




}
