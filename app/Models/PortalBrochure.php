<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalBrochure extends Model
{
    protected $table = 'portal_brochures';
    protected $fillable = ['title', 'file_path'];
}
