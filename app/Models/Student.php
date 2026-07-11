<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{

 protected $fillable = [
        'user_id',
        'course_id',
        'roll_no',
        'address',
        'dob',
        'joining_date'
    ];

        public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
       {

            return $this->hasOne(Student::class);

    }

    public function batch()
{
    return $this->belongsTo(StudentBatch::class,'batch_id');
}

public function attendances()
{
    return $this->hasMany(Attendance::class);
}

public function fees()
{
    return $this->hasMany(Fee::class);
}

public function placements()
{
    return $this->hasMany(Placement::class);
}
}
