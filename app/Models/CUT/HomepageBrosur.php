<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomepageBrosur extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'judul', 
        'image_path',
    ];
}
