<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = [
        'student_id',
        'total_fee',
        'paid_amount',
        'due_amount',
        'status',
        'payment_method',
        'payment_date',
        'remarks',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'total_fee'    => 'decimal:2',
        'paid_amount'  => 'decimal:2',
        'due_amount'   => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
