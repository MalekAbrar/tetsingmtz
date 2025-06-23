<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
        protected $fillable = [
        'id', // <-- this line is important for updateOrCreate
        'company_info',
        'facebook_link',
        'twitter_link',
        'instagram_link',
        'linkedin_link',
        'company_logo',
        'quick_links',
        'map_embed',
    ];

    protected $casts = [
        'quick_links' => 'array',
    ];
}
