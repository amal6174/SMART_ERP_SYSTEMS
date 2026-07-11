<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    protected $fillable = [
        'student_id',
        'company_name',
        'position',
        'location',
        'package',
        'placement_date',
        'placement_status',
        'remarks',
    ];

    protected $casts = [
        'placement_date'   => 'date',
        'placement_status' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
