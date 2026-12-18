<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jam extends Model
{
    use HasFactory; 

    protected $fillable = [ 
        'jam', 
        'instansi_id', 
        'tahun_ajaran_id'
    ]; 

    public function instansi() 
    { 
        return $this->belongsTo(Instansi::class); 
    }

    // public function jadwalSantri()
    // {
    //     return $this->hasMany(JadwalSantri::class);
    // }
}
