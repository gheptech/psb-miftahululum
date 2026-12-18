<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomepageSidebarImage extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'judul', 
        'image_path',
    ];
}
