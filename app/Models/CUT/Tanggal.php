<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tanggal extends Model
{
    use HasFactory; 
    
    protected $fillable = [ 
        'tanggal',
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
