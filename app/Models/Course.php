<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_name',
        'course_description',
        'course_image',
        'course_video',
        'permission_name',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public static function latest() {}
}
