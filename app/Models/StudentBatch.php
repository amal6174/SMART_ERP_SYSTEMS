<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentBatch extends Model
{
     protected $fillable = [

        'course_id',

        'trainer_id',

        'batch_name',

        'batch_code',

        'start_date',

        'end_date',

        'timing',

        'capacity',

        'status'
];

   public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class,'batch_id');
    }
}
