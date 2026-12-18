<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalWelcome extends Model
{
    protected $table = 'portal_welcome';
    protected $fillable = ['title', 'description'];
}
