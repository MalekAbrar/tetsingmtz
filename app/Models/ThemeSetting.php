<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThemeSetting extends Model
{
//  If your table name is not plural of model, define it (optional)
    protected $table = 'theme_settings';

    // Allow mass assignment
    protected $fillable = ['mode'];
}
