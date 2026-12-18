<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomepageSidebarVideo extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'judul', 
        'url',
        'video_path'
    ];
}
