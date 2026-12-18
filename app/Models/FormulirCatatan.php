<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormulirCatatan extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'judul', 
        'konten',
        'sub_konten',
    ];
}
