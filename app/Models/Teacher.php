<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    //
    public function training_Center()
    {
        return $this->belongsTo(training_Center::class);
    }
    public function area()
    {
        return $this->belongsTo(Area::class);
    }
    public function courses() {
        return $this->belongsToMany(Course::class, 'course_teacher');
    }
}
