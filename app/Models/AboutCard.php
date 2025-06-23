<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutCard extends Model
{
// public function section() {
//     return $this->belongsTo(AboutSection::class);
// }
protected $fillable = [
        'number',
        'title',
        'description',
        'color',
        // 'about_section_id', // optional if you set it manually or via relationship
    ];

    public function section()
    {
        return $this->belongsTo(AboutSection::class, 'about_section_id');
    }
}
