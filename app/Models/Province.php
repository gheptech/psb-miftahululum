<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'reg_provinces';

    public function regencies()
    {
        return $this->hasMany(Regency::class);
    }

    public function users() 
    { 
        return $this->hasMany(User::class); 
    }

    public function orangtua() 
    { 
        return $this->hasMany(OrangTua::class); 
    }
}
