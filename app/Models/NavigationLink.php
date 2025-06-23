<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavigationLink extends Model
{
    protected $fillable = ['label', 'url', 'parent_id', 'order'];

    public function children()
    {
        return $this->hasMany(NavigationLink::class, 'parent_id')->orderBy('order');
    }

    public function parent()
    {
        return $this->belongsTo(NavigationLink::class, 'parent_id');
    }
}
