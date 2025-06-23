<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceStat extends Model
{
    protected $fillable = ['title', 'value', 'color'];
}
