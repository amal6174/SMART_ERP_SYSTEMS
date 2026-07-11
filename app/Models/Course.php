<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'course_name',
        'duration',
         'fees',
         'description',
    ];
    public function students()
{

    return $this->hasMany(Student::class);

}


public function batches()
{
    return $this->hasMany(StudentBatch::class);
}



}
