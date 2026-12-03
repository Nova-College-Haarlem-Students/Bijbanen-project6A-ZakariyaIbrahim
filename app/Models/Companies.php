<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Companies extends Model
{
    protected $fillable = ['name', 'website'];

    public function branches()
    {
        return $this->hasMany(Branches::class, 'company_id');
    }
}
