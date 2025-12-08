<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Icd extends Model
{
    protected $table = 'icd';
    protected $fillable = [
        'code',
        'name',
        'type',
        'description'
    ];
}
