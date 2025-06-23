<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
//    public function cards() {
//     return $this->hasMany(AboutCard::class);

// }
protected $fillable = [
        'main_title',
        'description',
    ];
public function cards()
{
    return $this->hasMany(AboutCard::class);
}

}