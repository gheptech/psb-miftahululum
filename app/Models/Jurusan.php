<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'name',
        'instansi_id',
    ];

    public function instansi() 
    { 
        return $this->belongsTo(Instansi::class); 
    }

    public function pendaftarans() 
    { 
        return $this->hasMany(Pendaftaran::class); 
    }
}
