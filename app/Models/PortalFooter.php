<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalFooter extends Model
{
    protected $table = 'portal_footer';

    protected $fillable = [
        'slogan',
        'alamat',   // ganti dari 'sekretariat' ke 'alamat'
        'email',
        'facebook',
        'youtube',
        'instagram',
        'website'
    ];
}
