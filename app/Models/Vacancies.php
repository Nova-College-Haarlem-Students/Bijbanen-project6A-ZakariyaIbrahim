<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancies extends Model
{
    protected $fillable = [
        'branch_id',
        'title',
        'description',
        'hours_per_week',
        'min_age',
        'hourly_pay'
    ];

    public function branch()
    {
        return $this->belongsTo(Branches::class);
    }
}