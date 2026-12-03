<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branches extends Model
{
    protected $fillable = ['company_id', 'name', 'address', 'description'];

    public function company()
    {
        return $this->belongsTo(Companies::class);
    }

    public function vacancies()
    {
        return $this->hasMany(Vacancies::class, 'branch_id');
    }
}