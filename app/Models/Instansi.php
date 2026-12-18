<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Instansi extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'name', 'status'];

    public function users() 
    { 
        return $this->hasMany(User::class); 
    }

    public function jurusans() 
    { 
        return $this->hasMany(Jurusan::class, 'instansi_id'); 
    }

    public function pendaftarans() 
    { 
        return $this->hasMany(Pendaftaran::class, 'instansi_id'); 
    }
}
