<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'tutor_id',
        'category_id',
        'title',
        'description',
        'difficulty_level',
        'thumbnail_url',
        'status'
    ];

    // Semua user yang terkait course (tutor & student)
    public function users()
    {
        return $this->belongsToMany(User::class, 'course_user', 'course_id', 'user_id');
    }

      // relasi ke tutor
    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id'); 
        // 'tutor_id' = kolom di tabel courses yang menampung user_id tutor
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function progressTrackers()
    {
        return $this->hasMany(ProgressTracker::class);
    }

    public function forums()
    {
        return $this->hasMany(Forum::class);
    }

}
