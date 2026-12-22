<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hamlet extends Model
{
    protected $fillable = [
        'name',
        'rt_rw',
        'head_name',
    ];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}