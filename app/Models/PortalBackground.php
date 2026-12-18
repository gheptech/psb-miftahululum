<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalBackground extends Model
{
    protected $table = 'portal_backgrounds';
    protected $fillable = ['image_path'];
}
