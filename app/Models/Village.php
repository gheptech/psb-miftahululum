<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    protected $table = 'reg_villages';

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function users() 
    { 
        return $this->hasMany(User::class); 
    }
}
