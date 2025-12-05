<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // ✅ Fix: use correct table name
    protected $table = "services";

    protected $fillable = [
        'icon', 'title', 'subtitle', 'description',
    ];
}
