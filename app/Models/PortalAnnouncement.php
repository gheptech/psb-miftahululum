<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalAnnouncement extends Model
{
    protected $table = 'portal_announcements';
    protected $fillable = ['title', 'content'];
}
