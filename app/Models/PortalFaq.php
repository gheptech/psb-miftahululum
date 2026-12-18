<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalFaq extends Model
{
    protected $table = 'portal_faqs';
    protected $fillable = ['question', 'answer'];
}
