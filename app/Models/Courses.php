<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    use HasFactory;
     protected $fillable = ['teacher_id','title','description','duration'];

    public function teacher()
    {
        return $this->belongsTo(User::class,'teacher_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class,'course_id');
    }
}
