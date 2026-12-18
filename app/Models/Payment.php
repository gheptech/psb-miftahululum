<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [ 
        'name', 
        'instansi_id',
        'tahun_ajaran_id'
    ]; 

    public function instansi() 
    { 
        return $this->belongsTo(Instansi::class); 
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}
